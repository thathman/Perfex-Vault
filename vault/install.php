<?php

defined('BASEPATH') or exit('No direct script access allowed');

$CI = &get_instance();

if (!$CI->db->table_exists(db_prefix() . 'vault_requests')) {
    $CI->db->query('CREATE TABLE `' . db_prefix() . "vault_requests` (
      `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
      `customer_id` INT UNSIGNED NOT NULL,
      `contact_id` INT UNSIGNED NOT NULL,
      `email` VARCHAR(191) NOT NULL,
      `token_hash` VARCHAR(128) NOT NULL,
      `expires_at` DATETIME NOT NULL,
      `used_at` DATETIME NULL,
      `created_by` INT UNSIGNED NOT NULL,
      `created_at` DATETIME NOT NULL,
      PRIMARY KEY (`id`),
      KEY `customer_id` (`customer_id`),
      KEY `contact_id` (`contact_id`),
      KEY `expires_at` (`expires_at`)
    ) ENGINE=InnoDB DEFAULT CHARSET=" . $CI->db->char_set . ';');
}

if (!$CI->db->table_exists(db_prefix() . 'vault_logs')) {
    $CI->db->query('CREATE TABLE `' . db_prefix() . "vault_logs` (
      `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
      `vault_id` INT UNSIGNED NOT NULL,
      `action` VARCHAR(64) NOT NULL,
      `actor_type` VARCHAR(32) NOT NULL,
      `actor_id` INT UNSIGNED NOT NULL DEFAULT 0,
      `actor_name` VARCHAR(191) NOT NULL,
      `meta` TEXT NULL,
      `created_at` DATETIME NOT NULL,
      PRIMARY KEY (`id`),
      KEY `vault_id` (`vault_id`),
      KEY `action` (`action`)
    ) ENGINE=InnoDB DEFAULT CHARSET=" . $CI->db->char_set . ';');
}

if (!$CI->db->table_exists(db_prefix() . 'vault_tags')) {
    $CI->db->query('CREATE TABLE `' . db_prefix() . "vault_tags` (
      `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
      `name` VARCHAR(100) NOT NULL,
      `slug` VARCHAR(120) NOT NULL,
      `created_at` DATETIME NOT NULL,
      PRIMARY KEY (`id`),
      UNIQUE KEY `slug` (`slug`)
    ) ENGINE=InnoDB DEFAULT CHARSET=" . $CI->db->char_set . ';');
}

if (!$CI->db->table_exists(db_prefix() . 'vault_item_tags')) {
    $CI->db->query('CREATE TABLE `' . db_prefix() . "vault_item_tags` (
      `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
      `vault_id` INT UNSIGNED NOT NULL,
      `tag_id` INT UNSIGNED NOT NULL,
      PRIMARY KEY (`id`),
      UNIQUE KEY `uniq_vault_tag` (`vault_id`,`tag_id`),
      KEY `vault_id` (`vault_id`),
      KEY `tag_id` (`tag_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=" . $CI->db->char_set . ';');
}

if (!$CI->db->table_exists(db_prefix() . 'vault_project_links')) {
    $CI->db->query('CREATE TABLE `' . db_prefix() . "vault_project_links` (
      `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
      `vault_id` INT UNSIGNED NOT NULL,
      `project_id` INT UNSIGNED NOT NULL,
      `created_at` DATETIME NOT NULL,
      PRIMARY KEY (`id`),
      UNIQUE KEY `uniq_vault_project` (`vault_id`,`project_id`),
      KEY `vault_id` (`vault_id`),
      KEY `project_id` (`project_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=" . $CI->db->char_set . ';');
}

if (!total_rows(db_prefix() . 'emailtemplates', ['slug' => 'vault-secure-credential-request'])) {
    create_email_template(
        'Secure Credential Request',
        '<p>Hello {contact_firstname} {contact_lastname},</p><p>Please use the secure link below to submit your credentials:</p><p><a href="{vault_request_url}">{vault_request_url}</a></p><p>This link expires on {vault_request_expires_at} and can be used once.</p><p>Regards,<br>{companyname}</p>',
        'vault',
        'Vault Secure Credential Request',
        'vault-secure-credential-request',
        1
    );
}

if (!total_rows(db_prefix() . 'emailtemplates', ['slug' => 'vault-submission-confirm-client'])) {
    create_email_template(
        'Credentials Received',
        '<p>Hello {contact_firstname},</p><p>We received <strong>{vault_entries_count}</strong> credential item(s) successfully.</p><p>You can review/add more from your portal: <a href=\"{vault_portal_url}\">{vault_portal_url}</a></p><p>Regards,<br>{companyname}</p>',
        'client',
        'Vault Submission Confirmation (Client)',
        'vault-submission-confirm-client',
        1
    );
}

if (!total_rows(db_prefix() . 'emailtemplates', ['slug' => 'vault-submission-notification-staff'])) {
    create_email_template(
        'New Vault Credentials Submitted',
        '<p>A client has submitted new vault credentials.</p><p>Client email: <strong>{vault_client_email}</strong><br>Entries: <strong>{vault_entries_count}</strong></p><p>Review here: <a href=\"{vault_admin_url}\">{vault_admin_url}</a></p><p>{companyname}</p>',
        'staff',
        'Vault Submission Notification (Staff)',
        'vault-submission-notification-staff',
        1
    );
}
