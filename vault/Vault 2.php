<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Vault extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('vault_model');
    }

    public function index()
    {
        if (!staff_can('view', 'vault') && !is_admin()) {
            access_denied('vault');
        }

        $resendId = (int)$this->input->get('resend_request');
        if ($resendId > 0) {
            $this->resend_request($resendId);
            return;
        }
        $revokeId = (int)$this->input->get('revoke_request');
        if ($revokeId > 0) {
            $this->revoke_request($revokeId);
            return;
        }
        $cleanupRequests = (int)$this->input->get('cleanup_requests');
        if ($cleanupRequests === 1) {
            $this->cleanup_requests();
            return;
        }
        $cleanupLogs = (int)$this->input->get('cleanup_logs');
        if ($cleanupLogs === 1) {
            $this->cleanup_logs();
            return;
        }
        $shareVaultId = (int)$this->input->get('share_vault');
        if ($shareVaultId > 0) {
            $this->share_vault($shareVaultId);
            return;
        }
        $unshareVaultId = (int)$this->input->get('unshare_vault');
        if ($unshareVaultId > 0) {
            $this->unshare_vault($unshareVaultId);
            return;
        }
        $linkVaultId = (int)$this->input->get('link_vault');
        $linkProjectId = (int)$this->input->get('project_id');
        if ($linkVaultId > 0 && $linkProjectId > 0) {
            $this->link_project($linkVaultId, $linkProjectId);
            return;
        }
        $unlinkVaultId = (int)$this->input->get('unlink_vault');
        $unlinkProjectId = (int)$this->input->get('project_id');
        if ($unlinkVaultId > 0 && $unlinkProjectId > 0) {
            $this->unlink_project($unlinkVaultId, $unlinkProjectId);
            return;
        }

        $rows = $this->db->select('v.id,v.customer_id,v.server_address,v.username,v.visibility,v.creator_name,v.date_created,c.company')
            ->from(db_prefix() . 'vault v')
            ->join(db_prefix() . 'clients c', 'c.userid=v.customer_id', 'left')
            ->where('v.creator', 0)
            ->order_by('v.id', 'DESC')
            ->limit(500)
            ->get()->result_array();

        $ids = array_map(function ($r) { return (int)$r['id']; }, $rows);
        $data['tags_map'] = $this->vault_model->get_tags_map($ids);
        $data['project_links_map'] = $this->vault_model->get_project_links_map($ids);
        $projects = $this->db->select('id,name,clientid')->from(db_prefix() . 'projects')->order_by('id', 'DESC')->get()->result_array();
        $projectsByClient = [];
        foreach ($projects as $p) {
            $cid = (int)$p['clientid'];
            if (!isset($projectsByClient[$cid])) {
                $projectsByClient[$cid] = [];
            }
            $projectsByClient[$cid][] = $p;
        }
        $data['projects_by_client'] = $projectsByClient;
        $data['clients'] = $this->db->select('userid,company')->from(db_prefix() . 'clients')->order_by('company', 'ASC')->get()->result_array();
        $data['requests'] = $this->db->select('vr.*,c.company,ct.firstname,ct.lastname')
            ->from(db_prefix() . 'vault_requests vr')
            ->join(db_prefix() . 'clients c', 'c.userid=vr.customer_id', 'left')
            ->join(db_prefix() . 'contacts ct', 'ct.id=vr.contact_id', 'left')
            ->order_by('vr.id', 'DESC')
            ->limit(200)
            ->get()->result_array();
        $data['title'] = 'Vault Intake';
        $data['rows'] = $rows;

        $this->load->view('vault/manage', $data);
    }

    public function logs($vaultId)
    {
        if (!staff_can('view', 'vault') && !is_admin()) {
            access_denied('vault');
        }

        $vaultId = (int)$vaultId;
        $data['title'] = 'Vault Logs';
        $data['logs'] = $this->vault_model->get_logs($vaultId);
        $data['vault_id'] = $vaultId;

        $this->load->view('vault/logs', $data);
    }

    public function send_request($customerId)
    {
        if (!staff_can('create', 'vault') && !is_admin()) {
            access_denied('vault');
        }

        $customerId = (int)$customerId;
        $contact = $this->db->where('userid', $customerId)
            ->where('active', 1)
            ->order_by('is_primary', 'DESC')
            ->order_by('id', 'ASC')
            ->get(db_prefix() . 'contacts')
            ->row();

        if (!$contact || empty($contact->email)) {
            set_alert('warning', 'No active contact email found for this client.');
            redirect(admin_url('clients/client/' . $customerId . '?group=vault'));
        }

        $token = 'vr_' . bin2hex(random_bytes(24));
        $this->db->insert(db_prefix() . 'vault_requests', [
            'customer_id' => $customerId,
            'contact_id'  => (int)$contact->id,
            'email'       => $contact->email,
            'token_hash'  => hash('sha256', $token),
            'expires_at'  => date('Y-m-d H:i:s', strtotime('+72 hours')),
            'used_at'     => null,
            'created_by'  => get_staff_user_id(),
            'created_at'  => date('Y-m-d H:i:s'),
        ]);

        $sent = send_mail_template(
            'vault_secure_credential_request',
            VAULT_MODULE,
            $contact,
            [
                'url' => site_url('vault/collect?token=' . urlencode($token)),
                'expires_at' => date('Y-m-d H:i:s', strtotime('+72 hours')),
            ]
        );

        if ($sent) {
            set_alert('success', 'Vault request email sent to ' . $contact->email);
        } else {
            set_alert('warning', 'Vault request was created but email sending failed.');
        }

        redirect(admin_url('clients/client/' . $customerId . '?group=vault'));
    }

    public function resend_request($requestId)
    {
        if (!staff_can('create', 'vault') && !is_admin()) {
            access_denied('vault');
        }

        $requestId = (int)$requestId;
        $req = $this->db->where('id', $requestId)->get(db_prefix() . 'vault_requests')->row_array();
        if (!$req) {
            set_alert('warning', 'Request not found.');
            redirect(admin_url('vault'));
        }

        $token = 'vr_' . bin2hex(random_bytes(24));
        $this->db->where('id', $requestId)->update(db_prefix() . 'vault_requests', [
            'token_hash' => hash('sha256', $token),
            'expires_at' => date('Y-m-d H:i:s', strtotime('+72 hours')),
            'used_at'    => null,
            'created_by' => get_staff_user_id(),
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        $contact = $this->db->where('id', (int)$req['contact_id'])->get(db_prefix() . 'contacts')->row();
        if (!$contact) {
            set_alert('warning', 'Resend failed: contact no longer exists.');
            redirect(admin_url('vault'));
        }

        $sent = send_mail_template(
            'vault_secure_credential_request',
            VAULT_MODULE,
            $contact,
            [
                'url' => site_url('vault/collect?token=' . urlencode($token)),
                'expires_at' => date('Y-m-d H:i:s', strtotime('+72 hours')),
            ]
        );

        if ($sent) {
            set_alert('success', 'Vault request email resent to ' . $req['email']);
        } else {
            set_alert('warning', 'Resend failed to send email.');
        }

        redirect(admin_url('vault'));
    }

    public function revoke_request($requestId)
    {
        if (!staff_can('create', 'vault') && !is_admin()) {
            access_denied('vault');
        }

        $requestId = (int)$requestId;
        $req = $this->db->where('id', $requestId)->get(db_prefix() . 'vault_requests')->row_array();
        if (!$req) {
            set_alert('warning', 'Request not found.');
            redirect(admin_url('vault'));
        }

        $this->db->where('id', $requestId)->update(db_prefix() . 'vault_requests', [
            'used_at' => date('Y-m-d H:i:s'),
        ]);
        set_alert('success', 'Vault request revoked.');
        redirect(admin_url('vault'));
    }

    public function cleanup_requests()
    {
        if (!staff_can('delete', 'vault') && !is_admin()) {
            access_denied('vault');
        }

        $cutoff = date('Y-m-d H:i:s', strtotime('-30 days'));
        $this->db->group_start()
            ->where('used_at IS NOT NULL', null, false)
            ->or_where('expires_at <', $cutoff)
            ->group_end()
            ->delete(db_prefix() . 'vault_requests');

        set_alert('success', 'Old and used vault request links were cleaned up.');
        redirect(admin_url('vault'));
    }

    public function cleanup_logs()
    {
        if (!staff_can('delete', 'vault') && !is_admin()) {
            access_denied('vault');
        }

        $cutoff = date('Y-m-d H:i:s', strtotime('-90 days'));
        $this->db->where('created_at <', $cutoff)->delete(db_prefix() . 'vault_logs');

        set_alert('success', 'Old vault logs were cleaned up.');
        redirect(admin_url('vault'));
    }

    public function share_vault($vaultId)
    {
        if (!staff_can('create', 'vault') && !is_admin()) {
            access_denied('vault');
        }
        $this->vault_model->set_client_visibility((int)$vaultId, true);
        set_alert('success', 'Credential is now shared with client portal.');
        redirect(admin_url('vault'));
    }

    public function unshare_vault($vaultId)
    {
        if (!staff_can('create', 'vault') && !is_admin()) {
            access_denied('vault');
        }
        $this->vault_model->set_client_visibility((int)$vaultId, false);
        set_alert('success', 'Credential is now hidden from client portal.');
        redirect(admin_url('vault'));
    }

    public function link_project($vaultId, $projectId)
    {
        if (!staff_can('create', 'vault') && !is_admin()) {
            access_denied('vault');
        }
        $this->vault_model->link_project((int)$vaultId, (int)$projectId);
        set_alert('success', 'Credential linked to project.');
        redirect(admin_url('vault'));
    }

    public function unlink_project($vaultId, $projectId)
    {
        if (!staff_can('create', 'vault') && !is_admin()) {
            access_denied('vault');
        }
        $this->vault_model->unlink_project((int)$vaultId, (int)$projectId);
        set_alert('success', 'Credential unlinked from project.');
        redirect(admin_url('vault'));
    }
}
