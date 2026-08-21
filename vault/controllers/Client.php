<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Client extends ClientsController
{
    public function __construct()
    {
        parent::__construct();
        if (!is_client_logged_in()) {
            redirect(site_url('authentication'));
        }
        $this->load->model('vault_model');
    }

    public function index()
    {
        $clientId = get_client_user_id();
        $rows = $this->vault_model->get_client_visible_items((int)$clientId);

        $ids = array_map(function ($r) { return (int)$r['id']; }, $rows);

        $data['types'] = $this->vault_model->credential_types();
        $data['tags_map'] = $this->vault_model->get_tags_map($ids);
        $data['project_links_map'] = $this->vault_model->get_project_links_map($ids);
        $data['items'] = $rows;
        $data['title'] = 'Vault';
        $this->data($data);
        $this->view('vault/client');
        $this->layout();
    }

    public function submit()
    {
        if (!$this->input->post()) {
            redirect(site_url('vault/client'));
        }

        $vaultId = $this->vault_model->create_item(
            (int)get_client_user_id(),
            [
                'credential_type' => $this->input->post('credential_type', true),
                'label' => $this->input->post('label', true),
                'server_address' => $this->input->post('server_address', true),
                'port' => $this->input->post('port', true),
                'username' => $this->input->post('username', true),
                'secret' => $this->input->post('secret', false),
                'note' => $this->input->post('note', true),
                'tags' => $this->input->post('tags', true),
                'database_name' => $this->input->post('database_name', true),
                'api_provider' => $this->input->post('api_provider', true),
                'account_email' => $this->input->post('account_email', true),
                'license_key' => $this->input->post('license_key', true),
                'extra' => $this->input->post('extra', true),
            ],
            'client',
            0,
            'Client Portal'
        );

        if ($vaultId > 0) {
            set_alert('success', 'Credentials submitted securely.');
        } else {
            set_alert('warning', 'Label and secret are required.');
        }

        redirect(site_url('vault/client'));
    }
}
