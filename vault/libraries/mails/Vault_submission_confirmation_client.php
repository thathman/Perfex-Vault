<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Vault_submission_confirmation_client extends App_mail_template
{
    protected $for = 'customer';

    protected $contact;

    protected $dataArr;

    public $slug = 'vault-submission-confirm-client';

    public $rel_type = 'contact';

    public function __construct($contact, $dataArr)
    {
        parent::__construct();
        $this->contact = $contact;
        $this->dataArr = $dataArr;
    }

    public function build()
    {
        $this->ci->load->library('merge_fields/client_merge_fields');
        $this->to($this->contact->email)
            ->set_rel_id($this->contact->id)
            ->set_merge_fields('client_merge_fields', $this->contact->userid, $this->contact->id)
            ->set_merge_fields([
                '{vault_entries_count}' => (string)$this->dataArr['vault_entries_count'],
                '{vault_portal_url}' => (string)$this->dataArr['vault_portal_url'],
            ]);
    }
}
