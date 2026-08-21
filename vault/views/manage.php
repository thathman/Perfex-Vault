<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
  <div class="content">
    <div class="panel_s">
      <div class="panel-body">
        <div class="clearfix">
          <div class="pull-left">
            <h4 class="no-margin">Vault Intake (Native Perfex Vault)</h4>
          </div>
          <div class="pull-right vault-page-actions">
            <a href="#vaultRequestModal" data-toggle="modal" class="btn btn-primary btn-sm">Request credentials</a>
            <a href="<?php echo admin_url('vault?cleanup_requests=1'); ?>" class="btn btn-default btn-sm _delete">Cleanup Request Links</a>
            <a href="<?php echo admin_url('vault?cleanup_logs=1'); ?>" class="btn btn-default btn-sm _delete">Cleanup Logs</a>
          </div>
        </div>
        <hr class="hr-panel-heading" />
        <p>These entries were submitted by clients and stored in Perfex native vault (`tblvault`).</p>
        <div class="table-responsive">
        <table class="table table-striped table-vault-intake">
          <thead><tr><th>ID</th><th>Client</th><th>Server</th><th>Username</th><th>Tags</th><th>Projects</th><th>Portal</th><th>Creator</th><th>Created</th><th>Actions</th></tr></thead>
          <tbody>
          <?php foreach ($rows as $r) { ?>
            <tr>
              <td data-label="ID"><?php echo (int)$r['id']; ?></td>
              <td data-label="Client"><?php echo html_escape((string)$r['company']); ?></td>
              <td data-label="Server" class="vault-break"><?php echo html_escape($r['server_address']); ?></td>
              <td data-label="Username" class="vault-break"><?php echo html_escape($r['username']); ?></td>
              <td data-label="Tags"><?php echo html_escape(implode(', ', $tags_map[(int)$r['id']] ?? [])); ?></td>
              <td data-label="Projects" class="vault-projects-cell">
                <?php foreach (($project_links_map[(int)$r['id']] ?? []) as $pl) { ?>
                  <div class="vault-linked-project">
                    <?php echo html_escape($pl['project_name']); ?>
                    <a href="<?php echo admin_url('vault?unlink_vault=' . (int)$r['id'] . '&project_id=' . (int)$pl['project_id']); ?>" class="text-danger">x</a>
                  </div>
                <?php } ?>
                <form method="get" action="<?php echo admin_url('vault'); ?>" class="vault-project-link-form">
                  <input type="hidden" name="link_vault" value="<?php echo (int)$r['id']; ?>">
                  <select name="project_id" class="form-control input-sm">
                    <option value="">Link to project</option>
                    <?php foreach (($projects_by_client[(int)$r['customer_id']] ?? []) as $p) { ?>
                      <option value="<?php echo (int)$p['id']; ?>"><?php echo html_escape($p['name']); ?></option>
                    <?php } ?>
                  </select>
                  <button type="submit" class="btn btn-default btn-sm">Link</button>
                </form>
              </td>
              <td data-label="Portal"><?php echo ((int)($r['visibility'] ?? 1) === 2) ? 'Shared' : 'Hidden'; ?></td>
              <td data-label="Creator"><?php echo html_escape($r['creator_name']); ?></td>
              <td data-label="Created"><?php echo html_escape($r['date_created']); ?></td>
              <td data-label="Actions" class="vault-actions-cell">
                <a href="<?php echo admin_url('clients/client/' . (int)$r['customer_id'] . '?group=vault'); ?>" class="btn btn-default btn-sm">Client Vault</a>
                <a href="<?php echo admin_url('vault/logs/' . (int)$r['id']); ?>" class="btn btn-info btn-sm">Logs</a>
                <?php if ((int)($r['visibility'] ?? 1) === 2) { ?>
                  <a href="<?php echo admin_url('vault?unshare_vault=' . (int)$r['id']); ?>" class="btn btn-warning btn-sm">Hide</a>
                <?php } else { ?>
                  <a href="<?php echo admin_url('vault?share_vault=' . (int)$r['id']); ?>" class="btn btn-success btn-sm">Share</a>
                <?php } ?>
              </td>
            </tr>
          <?php } ?>
          </tbody>
        </table>
        </div>
      </div>
    </div>
    <div class="panel_s">
      <div class="panel-body">
        <div class="clearfix">
          <div class="pull-left">
            <h4 class="no-margin">Credential Request Links</h4>
          </div>
          <div class="pull-right">
            <a href="#vaultRequestModal" data-toggle="modal" class="btn btn-primary btn-sm">Request credentials</a>
          </div>
        </div>
        <hr class="hr-panel-heading" />
        <div class="table-responsive">
        <table class="table table-striped table-vault-requests">
          <thead><tr><th>ID</th><th>Client</th><th>Contact</th><th>Email</th><th>Expires</th><th>Used</th><th>Actions</th></tr></thead>
          <tbody>
          <?php foreach ($requests as $q) { ?>
            <tr>
              <td data-label="ID"><?php echo (int)$q['id']; ?></td>
              <td data-label="Client"><?php echo html_escape((string)$q['company']); ?></td>
              <td data-label="Contact"><?php echo html_escape(trim((string)$q['firstname'] . ' ' . (string)$q['lastname'])); ?></td>
              <td data-label="Email" class="vault-break"><?php echo html_escape((string)$q['email']); ?></td>
              <td data-label="Expires"><?php echo html_escape((string)$q['expires_at']); ?></td>
              <td data-label="Used"><?php echo empty($q['used_at']) ? 'No' : 'Yes'; ?></td>
              <td data-label="Actions" class="vault-actions-cell">
                <a href="<?php echo admin_url('vault?resend_request=' . (int)$q['id']); ?>" class="btn btn-info btn-sm">Resend</a>
                <a href="<?php echo admin_url('vault?revoke_request=' . (int)$q['id']); ?>" class="btn btn-danger btn-sm">Revoke</a>
                <a href="<?php echo admin_url('vault?cleanup_requests=1'); ?>" class="btn btn-default btn-sm _delete">Cleanup</a>
              </td>
            </tr>
          <?php } ?>
          </tbody>
        </table>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="vaultRequestModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form method="get" id="vault-request-form">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title">Send Secure Vault Request</h4>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label for="vault_request_customer_id">Client</label>
            <select name="customer_id" id="vault_request_customer_id" class="form-control" required>
              <option value="">Select client</option>
              <?php foreach (($clients ?? []) as $clientRow) { ?>
                <option value="<?php echo (int)$clientRow['userid']; ?>"><?php echo html_escape($clientRow['company']); ?></option>
              <?php } ?>
            </select>
          </div>
          <p class="text-muted">This will email the client's primary active contact a one-time secure credential request link.</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Send Request</button>
        </div>
      </div>
    </form>
  </div>
</div>
<style>
  .vault-page-actions {
    display: flex;
    flex-wrap: wrap;
    justify-content: flex-end;
    gap: 8px;
  }
  .vault-break {
    word-break: break-word;
  }
  .vault-linked-project {
    margin-bottom: 4px;
  }
  .vault-project-link-form {
    margin-top: 6px;
    display: flex;
    gap: 6px;
    align-items: center;
  }
  .vault-project-link-form select {
    min-width: 180px;
  }
  .vault-actions-cell {
    min-width: 220px;
  }
  .table-vault-intake td,
  .table-vault-intake th,
  .table-vault-requests td,
  .table-vault-requests th {
    vertical-align: top;
    white-space: normal;
  }
  .table-vault-intake .btn,
  .table-vault-requests .btn {
    margin-bottom: 4px;
  }
  @media (max-width: 767px) {
    .vault-page-actions {
      justify-content: flex-start;
      margin-top: 12px;
    }
    .vault-page-actions .btn {
      width: 100%;
    }
    .table-responsive {
      border: 0;
    }
    .table-vault-intake thead,
    .table-vault-requests thead {
      display: none;
    }
    .table-vault-intake,
    .table-vault-requests,
    .table-vault-intake tbody,
    .table-vault-requests tbody,
    .table-vault-intake tr,
    .table-vault-requests tr,
    .table-vault-intake td,
    .table-vault-requests td {
      display: block;
      width: 100%;
    }
    .table-vault-intake tr,
    .table-vault-requests tr {
      margin-bottom: 14px;
      border: 1px solid #e5e7eb;
      border-radius: 8px;
      background: #fff;
      overflow: hidden;
    }
    .table-vault-intake td,
    .table-vault-requests td {
      border-top: 0;
      border-bottom: 1px solid #f1f5f9;
      padding: 10px 12px;
    }
    .table-vault-intake td:last-child,
    .table-vault-requests td:last-child {
      border-bottom: 0;
    }
    .table-vault-intake td:before,
    .table-vault-requests td:before {
      content: attr(data-label);
      display: block;
      font-weight: 600;
      color: #475569;
      margin-bottom: 4px;
    }
    .vault-project-link-form {
      display: block;
    }
    .vault-project-link-form select,
    .vault-project-link-form .btn,
    .vault-actions-cell .btn {
      width: 100%;
      min-width: 0;
    }
    .vault-project-link-form .btn {
      margin-top: 8px;
    }
    .vault-actions-cell {
      min-width: 0;
    }
  }
</style>
<script>
  (function () {
    var form = document.getElementById('vault-request-form');
    if (!form) return;
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var clientId = document.getElementById('vault_request_customer_id').value;
      if (!clientId) return;
      form.setAttribute('action', '<?php echo admin_url('vault/send_request/'); ?>' + clientId);
      form.submit();
    });
  })();
</script>
<?php init_tail(); ?>
