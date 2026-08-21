<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Version_140 extends App_module_migration
{
    public function up()
    {
        $CI = &get_instance();

        foreach ([
            db_prefix() . 'vault_requests',
            db_prefix() . 'vault_logs',
            db_prefix() . 'vault_tags',
            db_prefix() . 'vault_item_tags',
            db_prefix() . 'vault_project_links',
        ] as $table) {
            if (!$CI->db->table_exists($table)) {
                return;
            }
        }

        if (!$CI->db->field_exists('created_at', db_prefix() . 'vault_requests')) {
            $CI->db->query("ALTER TABLE `" . db_prefix() . "vault_requests` ADD `created_at` DATETIME NOT NULL AFTER `created_by`");
        }

        if (!$CI->db->field_exists('last_updated', db_prefix() . 'vault')) {
            $CI->db->query("ALTER TABLE `" . db_prefix() . "vault` ADD `last_updated` DATETIME NULL DEFAULT NULL AFTER `date_created`");
        }

        if (!$CI->db->field_exists('last_updated_from', db_prefix() . 'vault')) {
            $CI->db->query("ALTER TABLE `" . db_prefix() . "vault` ADD `last_updated_from` VARCHAR(191) NULL DEFAULT NULL AFTER `last_updated`");
        }
    }
}
