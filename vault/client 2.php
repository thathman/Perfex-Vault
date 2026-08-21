<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php
if (!function_exists('vault_extract_meta_for_view')) {
  function vault_extract_meta_for_view($description)
  {
    $plain = trim(strip_tags((string)$description));
    $out = ['type' => '', 'label' => '', 'note' => '', 'meta' => []];
    if (preg_match('/Credential Type:\s*([^\r\n]+)/i', $plain, $m)) $out['type'] = trim($m[1]);
    if (preg_match('/Label:\s*([^\r\n]+)/i', $plain, $m)) $out['label'] = trim($m[1]);
    if (preg_match('/Note:\s*([^\r\n]+)/i', $plain, $m)) $out['note'] = trim($m[1]);
    if (preg_match('/Meta:\s*(\{.*\})/is', $plain, $m)) {
      $decoded = json_decode(trim($m[1]), true);
      if (is_array($decoded)) $out['meta'] = $decoded;
    }
    return $out;
  }
}
?>
<h3 class="tw-text-xl tw-font-semibold tw-mb-4">Vault</h3>

<div class="panel_s">
  <div class="panel-body">
    <h4 class="no-margin">Submit Credential</h4>
    <hr class="hr-panel-heading" />

    <form method="post" action="<?php echo site_url('vault/client/submit'); ?>" id="client-vault-form">
      <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
      <div class="form-group">
        <label>Credential Type</label>
        <select class="form-control" name="credential_type" id="credential_type">
          <?php foreach ($types as $value => $label) { ?>
            <option value="<?php echo html_escape($value); ?>"><?php echo html_escape($label); ?></option>
          <?php } ?>
        </select>
      </div>

      <div class="form-group">
        <label id="label_title">Label</label>
        <input type="text" class="form-control" name="label" id="label_input" required>
      </div>

      <div class="form-group" data-only="domain_hosting,server_access,database,username_password,email_smtp">
        <label id="server_title">Server / Service</label>
        <input type="text" class="form-control" name="server_address" id="server_input">
      </div>

      <div class="form-group" data-only="domain_hosting,server_access,database,email_smtp">
        <label>Port</label>
        <input type="number" class="form-control" name="port" min="1" max="65535">
      </div>

      <div class="form-group" data-only="domain_hosting,username_password,server_access,database,email_smtp">
        <label id="username_title">Username / Email</label>
        <input type="text" class="form-control" name="username" id="username_input">
      </div>

      <div class="form-group">
        <label id="secret_title">Secret / Password / Key</label>
        <input type="password" class="form-control" name="secret" id="secret_input" required>
      </div>

      <div class="form-group" data-only="api_key,token">
        <label>API Provider</label>
        <input type="text" class="form-control" name="api_provider">
      </div>

      <div class="form-group" data-only="database">
        <label>Database Name</label>
        <input type="text" class="form-control" name="database_name">
      </div>

      <div class="form-group" data-only="email_smtp">
        <label>Account Email</label>
        <input type="text" class="form-control" name="account_email">
      </div>

      <div class="form-group" data-only="license">
        <label>License Key</label>
        <input type="text" class="form-control" name="license_key">
      </div>

      <div class="form-group"><label>Tags (comma separated)</label><input type="text" class="form-control" name="tags"></div>
      <div class="form-group"><label>Extra Context</label><input type="text" class="form-control" name="extra"></div>
      <div class="form-group"><label>Description / Notes</label><textarea class="form-control" name="note" rows="3"></textarea></div>

      <button class="btn btn-primary" type="submit">Submit Securely</button>
    </form>
  </div>
</div>

<div class="panel_s">
  <div class="panel-body">
    <h4 class="no-margin">Credentials Shared With You</h4>
    <hr class="hr-panel-heading" />
    <?php if (empty($items)) { ?>
      <p class="text-muted">No credentials available yet.</p>
    <?php } ?>
    <?php foreach ($items as $i) { ?>
      <?php
        $parsed = vault_extract_meta_for_view($i['description'] ?? '');
        $itemTags = implode(', ', $tags_map[(int)$i['id']] ?? []);
        $projectNames = implode(', ', array_map(function ($p) { return $p['project_name']; }, $project_links_map[(int)$i['id']] ?? []));
      ?>
      <div class="panel panel-default">
        <div class="panel-body">
          <div class="row">
            <div class="col-md-6">
              <p><strong>Type:</strong> <?php echo html_escape($parsed['type'] ?: 'other'); ?></p>
              <p><strong>Label:</strong> <?php echo html_escape($parsed['label'] ?: '-'); ?></p>
              <p><strong>Server / Service:</strong> <?php echo html_escape($i['server_address'] ?: '-'); ?></p>
              <p><strong>Port:</strong> <?php echo html_escape((string)($i['port'] ?? '-')); ?></p>
              <p><strong>Username:</strong> <?php echo html_escape($i['username'] ?: '-'); ?></p>
              <?php $secretValue = ''; try { $secretValue = (string)$this->encryption->decrypt($i['password']); } catch (\Throwable $e) { $secretValue = ''; } ?>
              <p>
                <strong>Password / Secret:</strong>
                <span class="vault-secret-wrap">
                  <input type="password" class="form-control input-sm vault-secret-input" style="max-width:360px;display:inline-block;" readonly value="<?php echo html_escape($secretValue); ?>">
                  <button type="button" class="btn btn-default btn-sm vault-secret-toggle">Show</button>
                </span>
              </p>
            </div>
            <div class="col-md-6">
              <p><strong>Tags:</strong> <?php echo html_escape($itemTags !== '' ? $itemTags : '-'); ?></p>
              <p><strong>Projects:</strong> <?php echo html_escape($projectNames !== '' ? $projectNames : '-'); ?></p>
              <p><strong>Notes:</strong> <?php echo html_escape($parsed['note'] ?: '-'); ?></p>
              <?php if (!empty($parsed['meta']) && is_array($parsed['meta'])) { ?>
                <p><strong>Extra Metadata:</strong></p>
                <ul style="padding-left:18px;">
                  <?php foreach ($parsed['meta'] as $k => $v) { if ($v === '' || $v === null) continue; ?>
                    <li><?php echo html_escape((string)$k . ': ' . (is_scalar($v) ? (string)$v : json_encode($v))); ?></li>
                  <?php } ?>
                </ul>
              <?php } ?>
              <p class="text-muted" style="margin-top:8px;">Created: <?php echo html_escape($i['date_created']); ?></p>
            </div>
          </div>
        </div>
      </div>
    <?php } ?>
  </div>
</div>

<script>
(function(){
  function applyLabels(){
    var type = document.getElementById('credential_type').value;
    var map = {
      domain_hosting: {label:'Registrar Account', labelPh:'Namecheap Main Account', server:'Registrar Name or URL', serverPh:'https://www.namecheap.com', username:'Registrar Username / Email', usernamePh:'domains@client.com', secret:'Registrar Password', secretPh:'••••••••'},
      api_key: {label:'API Access Label', labelPh:'OpenAI Production Key', server:'Service URL (optional)', serverPh:'https://api.openai.com', username:'Account Email (optional)', usernamePh:'cto@client.com', secret:'API Key', secretPh:'sk-live-...'},
      token: {label:'Token Label', labelPh:'GitHub Bearer Token', server:'Service URL (optional)', serverPh:'https://api.github.com', username:'Account/User (optional)', usernamePh:'airix-admin', secret:'Access Token / Bearer Token', secretPh:'ghp_...'},
      database: {label:'Database Access Label', labelPh:'Production MySQL', server:'Database Host', serverPh:'db.airixmedia.com', username:'Database Username', usernamePh:'airix_prod_user', secret:'Database Password', secretPh:'••••••••'},
      email_smtp: {label:'Email Account Label', labelPh:'Brevo SMTP Primary', server:'Mail Server / Host', serverPh:'smtp-relay.brevo.com', username:'Email Username', usernamePh:'928132002@smtp-brevo.com', secret:'Email/SMTP Password', secretPh:'xsmtpsib-...'},
      server_access: {label:'Server Access Label', labelPh:'VPS Root Access', server:'Server Hostname / IP', serverPh:'145.223.xxx.xxx', username:'Server Username', usernamePh:'root', secret:'Server Password / Private Key', secretPh:'•••••••• or -----BEGIN...'},
      ssh_key: {label:'SSH Key Label', labelPh:'Deploy Key (Prod)', server:'Server Hostname / IP (optional)', serverPh:'ssh.airixmedia.com', username:'SSH Username (optional)', usernamePh:'ubuntu', secret:'Private Key / Passphrase', secretPh:'-----BEGIN OPENSSH PRIVATE KEY-----'},
      username_password: {label:'Credential Label', labelPh:'WordPress Admin', server:'Service URL / Host', serverPh:'https://clientsite.com/wp-admin', username:'Username / Email', usernamePh:'admin@client.com', secret:'Password', secretPh:'••••••••'},
      license: {label:'License Label', labelPh:'cPanel License', server:'Vendor URL (optional)', serverPh:'https://verify.cpanel.net', username:'Licensed User/Email (optional)', usernamePh:'owner@client.com', secret:'License Secret / Password', secretPh:'LIC-XXXX-XXXX'},
      other: {label:'Credential Label', labelPh:'Internal Tool Access', server:'Service / Context', serverPh:'https://internal.client.com', username:'Username / Account (optional)', usernamePh:'ops_user', secret:'Secret Value', secretPh:'paste secret value'}
    };
    var cfg = map[type] || map.other;
    document.getElementById('label_title').textContent = cfg.label;
    document.getElementById('label_input').placeholder = cfg.labelPh;
    document.getElementById('server_title').textContent = cfg.server;
    document.getElementById('server_input').placeholder = cfg.serverPh;
    document.getElementById('username_title').textContent = cfg.username;
    document.getElementById('username_input').placeholder = cfg.usernamePh;
    document.getElementById('secret_title').textContent = cfg.secret;
    document.getElementById('secret_input').placeholder = cfg.secretPh;
  }
  function updateVisibility(){
    var type = document.getElementById('credential_type').value;
    document.querySelectorAll('#client-vault-form [data-only]').forEach(function(el){
      var allowed = el.getAttribute('data-only').split(',');
      el.style.display = allowed.indexOf(type) > -1 ? '' : 'none';
    });
    applyLabels();
  }
  document.getElementById('credential_type').addEventListener('change', updateVisibility);
  updateVisibility();
})();
document.querySelectorAll('.vault-secret-toggle').forEach(function(btn){
  btn.addEventListener('click', function(){
    var input = this.parentNode.querySelector('.vault-secret-input');
    if (!input) return;
    if (input.type === 'password') {
      input.type = 'text';
      this.textContent = 'Hide';
    } else {
      input.type = 'password';
      this.textContent = 'Show';
    }
  });
});
</script>
