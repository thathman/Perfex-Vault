<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Vault_secure_credential_request extends App_mail_template
{
    protected $for = 'customer';

    protected $contact;

    protected $request_data;

    public $slug = 'vault-secure-credential-request';

    public $rel_type = 'contact';

    public function __construct($contact, $request_data)
    {
        parent::__construct();

        $this->contact = $contact;
        $this->request_data = $request_data;
    }

    public function build()
    {
        $this->ci->load->library('merge_fields/client_merge_fields');

        $this->to($this->contact->email)
            ->set_rel_id($this->contact->id)
            ->set_merge_fields('client_merge_fields', $this->contact->userid, $this->contact->id)
            ->set_merge_fields([
                '{vault_request_url}' => $this->request_data['url'],
                '{vault_request_expires_at}' => $this->request_data['expires_at'],
            ]);
    }
}
