<?php

defined('BASEPATH') or exit('No direct script access allowed');

/*
Module Name: Vault
Description: Client vault intake that writes into Perfex native vault
Version: 1.4.0
Requires at least: 3.0.*
*/

define('VAULT_MODULE', 'vault');

hooks()->add_action('admin_init', 'vault_module_init_menu_items');
hooks()->add_action('clients_init', 'vault_clients_menu_item');
hooks()->add_action('admin_init', 'vault_permissions');

register_activation_hook(VAULT_MODULE, 'vault_module_activation_hook');
function vault_module_activation_hook()
{
    require_once(__DIR__ . '/install.php');
}

function vault_permissions()
{
    $capabilities = [];
    $capabilities['capabilities'] = [
        'view'   => _l('permission_view'),
        'create' => _l('permission_create'),
    ];
    register_staff_capabilities('vault', $capabilities, 'Vault');
}

function vault_module_init_menu_items()
{
    $CI = &get_instance();
    $CI->app_menu->add_sidebar_menu_item('vault', [
        'name'     => 'Vault Intake',
        'href'     => admin_url('vault'),
        'position' => 35,
        'icon'     => 'fa fa-lock',
    ]);
}

function vault_clients_menu_item()
{
    if (is_client_logged_in()) {
        add_theme_menu_item('vault-client', [
            'name'     => 'Vault',
            'href'     => site_url('vault/client'),
            'position' => 40,
        ]);
    }
}
