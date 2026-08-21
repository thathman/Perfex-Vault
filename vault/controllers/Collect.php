<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Collect extends App_Controller
{
    public function index()
    {
        $token = trim((string)$this->input->get('token', true));
        if ($token === '') {
            return $this->render_error('Invalid request token.', 400, null);
        }

        $hash = hash('sha256', $token);
        $req = $this->db->where('token_hash', $hash)->get(db_prefix() . 'vault_requests')->row_array();
        if (!$req) {
            return $this->render_error('Invalid request token.', 404, null);
        }

        $contact = $this->db->where('id', (int)$req['contact_id'])->where('active', 1)->get(db_prefix() . 'contacts')->row_array();
        $portalMagicUrl = site_url('vault/client');

        if (!empty($req['used_at'])) {
            return $this->render_error('This secure link has already been used.', 410, $portalMagicUrl);
        }
        if (strtotime($req['expires_at']) < time()) {
            return $this->render_error('This secure link has expired.', 410, $portalMagicUrl);
        }

        $contactSessionId = (int)$this->session->userdata('contact_user_id');
        if ($contact && $contactSessionId !== (int)$req['contact_id']) {
            $this->session->set_userdata([
                'client_user_id'   => (int)$contact['userid'],
                'contact_user_id'  => (int)$contact['id'],
                'client_logged_in' => true,
            ]);
        }

        if ($this->input->post()) {
            $created = 0;

            $types = (array)$this->input->post('credential_type');
            $labels = (array)$this->input->post('label');
            $servers = (array)$this->input->post('server_address');
            $ports = (array)$this->input->post('port');
            $usernames = (array)$this->input->post('username');
            $secrets = (array)$this->input->post('secret', false);
            $notes = (array)$this->input->post('note');
            $tags = (array)$this->input->post('tags');
            $databaseNames = (array)$this->input->post('database_name');
            $apiProviders = (array)$this->input->post('api_provider');
            $accountEmails = (array)$this->input->post('account_email');
            $licenseKeys = (array)$this->input->post('license_key');
            $extras = (array)$this->input->post('extra');

            $max = max(count($labels), count($secrets));
            for ($i = 0; $i < $max; $i++) {
                $id = $this->create_item((int)$req['customer_id'], [
                    'credential_type' => $types[$i] ?? 'other',
                    'label' => $labels[$i] ?? '',
                    'server_address' => $servers[$i] ?? '',
                    'port' => $ports[$i] ?? '',
                    'username' => $usernames[$i] ?? '',
                    'secret' => $secrets[$i] ?? '',
                    'note' => $notes[$i] ?? '',
                    'tags' => $tags[$i] ?? '',
                    'database_name' => $databaseNames[$i] ?? '',
                    'api_provider' => $apiProviders[$i] ?? '',
                    'account_email' => $accountEmails[$i] ?? '',
                    'license_key' => $licenseKeys[$i] ?? '',
                    'extra' => $extras[$i] ?? '',
                ], 'client', (int)$req['contact_id'], 'Vault Request');

                if ($id > 0) {
                    $created++;
                }
            }

            if ($created > 0) {
                $this->db->where('id', (int)$req['id'])->update(db_prefix() . 'vault_requests', ['used_at' => date('Y-m-d H:i:s')]);
                $this->send_submission_notifications($req, $contact, $created);

                $this->load->view('vault/collect_success', [
                    'created' => $created,
                    'portal_url' => $portalMagicUrl ?: site_url('vault/client'),
                ]);
                return;
            }

            return $this->render_error('No valid credentials were submitted. Please try again.', 422, $portalMagicUrl);
        }

        $data['types'] = $this->credential_types();
        $data['token'] = $token;
        $data['expires_at'] = $req['expires_at'];
        $this->load->view('vault/collect', $data);
    }

    private function render_error($message, $statusCode = 400, $portalUrl = null)
    {
        $this->output->set_status_header((int)$statusCode);
        $this->load->view('vault/collect_error', [
            'message' => $message,
            'portal_url' => $portalUrl ?: site_url('authentication'),
        ]);
    }

    private function send_submission_notifications(array $req, ?array $contact, int $count)
    {
        $portal = site_url('vault/client');
        $clientSent = false;

        if ($contact && !empty($contact['email'])) {
            $contactObj = (object)$contact;
            $clientSent = send_mail_template(
                'vault_submission_confirmation_client',
                VAULT_MODULE,
                $contactObj,
                [
                    'vault_entries_count' => (string)$count,
                    'vault_portal_url' => $portal,
                ]
            );
        }

        $staffRecipients = $this->db->query('SELECT DISTINCT s.staffid,s.email FROM ' . db_prefix() . 'staff s LEFT JOIN ' . db_prefix() . 'staff_permissions sp ON sp.staff_id=s.staffid AND sp.feature="vault" AND sp.capability="view" WHERE s.active=1 AND (s.admin=1 OR sp.staff_id IS NOT NULL)')->result_array();

        foreach ($staffRecipients as $staff) {
            if (empty($staff['email'])) {
                continue;
            }
            send_mail_template(
                'vault_submission_notification_staff',
                VAULT_MODULE,
                $staff['email'],
                (int)$staff['staffid'],
                [
                    'client_email' => (string)($req['email'] ?? ''),
                    'vault_entries_count' => (string)$count,
                    'vault_admin_url' => admin_url('vault'),
                ]
            );
        }

        return $clientSent;
    }

    private function credential_types()
    {
        return [
            'username_password' => 'Username/Password',
            'domain_hosting' => 'Domain/Hosting Registrar',
            'api_key' => 'API Key',
            'token' => 'Token/Bearer',
            'server_access' => 'Server Access',
            'database' => 'Database',
            'ssh_key' => 'SSH Key / Private Key',
            'email_smtp' => 'Email / SMTP',
            'license' => 'Software License',
            'other' => 'Other Secret',
        ];
    }

    private function create_item($customerId, $payload, $actorType, $actorId, $actorName)
    {
        $type = trim((string)($payload['credential_type'] ?? 'other'));
        $label = trim((string)($payload['label'] ?? ''));
        $server = trim((string)($payload['server_address'] ?? ''));
        $port = trim((string)($payload['port'] ?? ''));
        $username = trim((string)($payload['username'] ?? ''));
        $secret = trim((string)($payload['secret'] ?? ''));
        $note = trim((string)($payload['note'] ?? ''));
        $tags = trim((string)($payload['tags'] ?? ''));

        if ($label === '' || $secret === '') {
            return 0;
        }

        $meta = [
            'type' => $type,
            'label' => $label,
            'database_name' => trim((string)($payload['database_name'] ?? '')),
            'api_provider' => trim((string)($payload['api_provider'] ?? '')),
            'account_email' => trim((string)($payload['account_email'] ?? '')),
            'license_key' => trim((string)($payload['license_key'] ?? '')),
            'extra' => trim((string)($payload['extra'] ?? '')),
        ];

        $description = "Credential Type: {$type}\nLabel: {$label}";
        if ($note !== '') {
            $description .= "\nNote: {$note}";
        }
        $description .= "\nMeta: " . json_encode($meta);

        $row = [
            'customer_id'       => (int)$customerId,
            'server_address'    => $server === '' ? 'N/A' : $server,
            'username'          => $username === '' ? '-' : $username,
            'password'          => $this->encryption->encrypt($secret),
            'description'       => nl2br($description),
            'creator'           => $actorType === 'staff' ? (int)$actorId : 0,
            'creator_name'      => $actorName,
            'visibility'        => 2,
            'share_in_projects' => 0,
            'date_created'      => date('Y-m-d H:i:s'),
        ];

        if ($port !== '' && ctype_digit($port)) {
            $row['port'] = (int)$port;
        }

        $this->db->insert(db_prefix() . 'vault', $row);
        $vaultId = (int)$this->db->insert_id();
        if ($vaultId < 1) {
            return 0;
        }

        $this->sync_tags($vaultId, $tags);
        $this->log_action($vaultId, 'create', $actorType, (int)$actorId, $actorName, json_encode(['type' => $type, 'label' => $label]));

        return $vaultId;
    }

    private function sync_tags($vaultId, $tagsCsv)
    {
        $parts = array_filter(array_map('trim', explode(',', (string)$tagsCsv)));
        foreach ($parts as $tag) {
            $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $tag));
            $slug = trim($slug, '-');
            if ($slug === '') {
                continue;
            }

            $tagRow = $this->db->where('slug', $slug)->get(db_prefix() . 'vault_tags')->row_array();
            if (!$tagRow) {
                $this->db->insert(db_prefix() . 'vault_tags', [
                    'name' => $tag,
                    'slug' => $slug,
                    'created_at' => date('Y-m-d H:i:s'),
                ]);
                $tagId = (int)$this->db->insert_id();
            } else {
                $tagId = (int)$tagRow['id'];
            }

            $exists = $this->db->where('vault_id', (int)$vaultId)->where('tag_id', $tagId)->get(db_prefix() . 'vault_item_tags')->row_array();
            if (!$exists) {
                $this->db->insert(db_prefix() . 'vault_item_tags', [
                    'vault_id' => (int)$vaultId,
                    'tag_id' => $tagId,
                ]);
            }
        }
    }

    private function log_action($vaultId, $action, $actorType, $actorId, $actorName, $meta = null)
    {
        $this->db->insert(db_prefix() . 'vault_logs', [
            'vault_id' => (int)$vaultId,
            'action' => (string)$action,
            'actor_type' => (string)$actorType,
            'actor_id' => (int)$actorId,
            'actor_name' => (string)$actorName,
            'meta' => $meta,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
