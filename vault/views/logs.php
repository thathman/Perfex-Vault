<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
  <div class="content">
    <div class="panel_s">
      <div class="panel-body">
        <h4 class="no-margin">Vault Logs #<?php echo (int)$vault_id; ?></h4>
        <hr class="hr-panel-heading" />
        <table class="table table-striped">
          <thead><tr><th>ID</th><th>Action</th><th>Actor</th><th>Meta</th><th>Created</th></tr></thead>
          <tbody>
          <?php foreach ($logs as $log) { ?>
            <tr>
              <td><?php echo (int)$log['id']; ?></td>
              <td><?php echo html_escape($log['action']); ?></td>
              <td><?php echo html_escape($log['actor_type'] . ' #' . $log['actor_id'] . ' (' . $log['actor_name'] . ')'); ?></td>
              <td><code><?php echo html_escape((string)$log['meta']); ?></code></td>
              <td><?php echo html_escape($log['created_at']); ?></td>
            </tr>
          <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php init_tail(); ?>
