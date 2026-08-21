<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Vault_model extends App_Model
{
    public function credential_types()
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

    public function create_item($customerId, $payload, $actorType, $actorId, $actorName)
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

    public function sync_tags($vaultId, $tagsCsv)
    {
        $parts = array_filter(array_map('trim', explode(',', (string)$tagsCsv)));
        if (count($parts) === 0) {
            return;
        }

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

    public function log_action($vaultId, $action, $actorType, $actorId, $actorName, $meta = null)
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

    public function get_logs($vaultId)
    {
        return $this->db->where('vault_id', (int)$vaultId)->order_by('id', 'DESC')->get(db_prefix() . 'vault_logs')->result_array();
    }

    public function get_tags_map(array $vaultIds)
    {
        if (count($vaultIds) === 0) {
            return [];
        }

        $rows = $this->db->select('vit.vault_id, vt.name')
            ->from(db_prefix() . 'vault_item_tags vit')
            ->join(db_prefix() . 'vault_tags vt', 'vt.id = vit.tag_id', 'inner')
            ->where_in('vit.vault_id', $vaultIds)
            ->get()
            ->result_array();

        $map = [];
        foreach ($rows as $row) {
            $id = (int)$row['vault_id'];
            if (!isset($map[$id])) {
                $map[$id] = [];
            }
            $map[$id][] = $row['name'];
        }
        return $map;
    }

    public function get_client_visible_items($clientId)
    {
        return $this->db->where('customer_id', (int)$clientId)
            ->group_start()
            ->where('creator', 0)
            ->or_where('visibility', 2)
            ->group_end()
            ->order_by('id', 'DESC')
            ->get(db_prefix() . 'vault')
            ->result_array();
    }

    public function set_client_visibility($vaultId, $visibleToClient)
    {
        $this->db->where('id', (int)$vaultId)->update(db_prefix() . 'vault', [
            'visibility' => $visibleToClient ? 2 : 1,
            'last_updated' => date('Y-m-d H:i:s'),
            'last_updated_from' => 'Vault Module',
        ]);
    }

    public function link_project($vaultId, $projectId)
    {
        $exists = $this->db->where('vault_id', (int)$vaultId)
            ->where('project_id', (int)$projectId)
            ->get(db_prefix() . 'vault_project_links')
            ->row_array();
        if ($exists) {
            return;
        }
        $this->db->insert(db_prefix() . 'vault_project_links', [
            'vault_id' => (int)$vaultId,
            'project_id' => (int)$projectId,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        $this->db->where('id', (int)$vaultId)->update(db_prefix() . 'vault', ['share_in_projects' => 1]);
    }

    public function unlink_project($vaultId, $projectId)
    {
        $this->db->where('vault_id', (int)$vaultId)
            ->where('project_id', (int)$projectId)
            ->delete(db_prefix() . 'vault_project_links');

        $left = $this->db->where('vault_id', (int)$vaultId)->count_all_results(db_prefix() . 'vault_project_links');
        if ((int)$left === 0) {
            $this->db->where('id', (int)$vaultId)->update(db_prefix() . 'vault', ['share_in_projects' => 0]);
        }
    }

    public function get_project_links_map(array $vaultIds)
    {
        if (count($vaultIds) === 0) {
            return [];
        }

        $rows = $this->db->select('vpl.vault_id,p.id as project_id,p.name as project_name')
            ->from(db_prefix() . 'vault_project_links vpl')
            ->join(db_prefix() . 'projects p', 'p.id=vpl.project_id', 'left')
            ->where_in('vpl.vault_id', $vaultIds)
            ->order_by('vpl.id', 'DESC')
            ->get()
            ->result_array();

        $map = [];
        foreach ($rows as $row) {
            $id = (int)$row['vault_id'];
            if (!isset($map[$id])) {
                $map[$id] = [];
            }
            $map[$id][] = [
                'project_id' => (int)$row['project_id'],
                'project_name' => (string)$row['project_name'],
            ];
        }
        return $map;
    }
}
