<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Vault_submission_notification_staff extends App_mail_template
{
    protected $for = 'staff';

    protected $staffEmail;

    protected $staffId;

    protected $dataArr;

    public $slug = 'vault-submission-notification-staff';

    public $rel_type = 'staff';

    public function __construct($staffEmail, $staffId, $dataArr)
    {
        parent::__construct();
        $this->staffEmail = $staffEmail;
        $this->staffId = (int)$staffId;
        $this->dataArr = $dataArr;
    }

    public function build()
    {
        $this->to($this->staffEmail)
            ->set_rel_id($this->staffId)
            ->set_staff_id($this->staffId)
            ->set_merge_fields([
                '{vault_entries_count}' => (string)$this->dataArr['vault_entries_count'],
                '{vault_client_email}' => (string)$this->dataArr['client_email'],
                '{vault_admin_url}' => (string)$this->dataArr['vault_admin_url'],
            ]);
    }
}
