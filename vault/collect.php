<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Secure Credential Submission</title>
  <style>
    body{font-family:Arial,sans-serif;background:#f7f8fb;margin:0;padding:24px;color:#111}
    .wrap{max-width:760px;margin:0 auto;background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:20px}
    .row{display:grid;grid-template-columns:1fr;gap:10px}
    input,select,textarea{width:100%;padding:10px;border:1px solid #d1d5db;border-radius:8px}
    .card{border:1px solid #e5e7eb;border-radius:10px;padding:12px;margin:12px 0;background:#fafafa}
    .btn{background:#2563eb;color:#fff;border:0;border-radius:8px;padding:10px 14px;cursor:pointer}
    .btn2{background:#fff;border:1px solid #cbd5e1;color:#111}
    .muted{color:#6b7280;font-size:13px}
    .tp-hidden{display:none}
    @media (max-width: 768px){ body{padding:12px} .wrap{padding:14px} }
  </style>
  <script>
    function setFieldVisibility(root){
      const type = root.querySelector('select[name="credential_type[]"]').value;
      root.querySelectorAll('[data-only]').forEach(function(el){
        const allowed = el.getAttribute('data-only').split(',');
        el.classList.toggle('tp-hidden', allowed.indexOf(type) === -1);
      });
    }
    function addRow(){
      const tpl = document.getElementById('row-template');
      const node = tpl.cloneNode(true);
      node.removeAttribute('id');
      node.style.display = 'block';
      document.getElementById('rows').appendChild(node);
      const select = node.querySelector('select[name="credential_type[]"]');
      select.addEventListener('change', function(){ setFieldVisibility(node); });
      setFieldVisibility(node);
    }
    function removeRow(btn){
      const card = btn.closest('.card');
      card.parentNode.removeChild(card);
    }
  </script>
</head>
<body>
  <div class="wrap">
    <h2>Secure Credential Collection</h2>
    <p class="muted">This one-time link expires at <?php echo html_escape($expires_at); ?>. Add as many credentials as needed.</p>

    <form method="post" action="<?php echo site_url('vault/collect?token=' . urlencode($token)); ?>">
      <div id="rows"></div>

      <div class="card" id="row-template" style="display:none">
        <div class="row">
          <div>
            <label>Credential Type</label>
            <select name="credential_type[]">
              <?php foreach ($types as $value => $label) { ?>
                <option value="<?php echo html_escape($value); ?>"><?php echo html_escape($label); ?></option>
              <?php } ?>
            </select>
          </div>
          <div>
            <label>Label</label>
            <input type="text" name="label[]" placeholder="e.g. Production API" />
          </div>
          <div data-only="domain_hosting,server_access,database,username_password,email_smtp">
            <label>Server / Host / Service</label>
            <input type="text" name="server_address[]" placeholder="e.g. registrar URL or host" />
          </div>
          <div data-only="domain_hosting,server_access,database,email_smtp">
            <label>Port</label>
            <input type="number" name="port[]" min="1" max="65535" />
          </div>
          <div data-only="domain_hosting,username_password,server_access,database,email_smtp">
            <label>Username / Email</label>
            <input type="text" name="username[]" />
          </div>
          <div>
            <label>Secret / Password / Key</label>
            <input type="password" name="secret[]" />
          </div>
          <div data-only="api_key,token">
            <label>API Provider (optional)</label>
            <input type="text" name="api_provider[]" />
          </div>
          <div data-only="database">
            <label>Database Name (optional)</label>
            <input type="text" name="database_name[]" />
          </div>
          <div data-only="email_smtp">
            <label>Account Email (optional)</label>
            <input type="text" name="account_email[]" />
          </div>
          <div data-only="license">
            <label>License Key (optional)</label>
            <input type="text" name="license_key[]" />
          </div>
          <div>
            <label>Tags (comma separated)</label>
            <input type="text" name="tags[]" placeholder="prod, billing, cloudflare" />
          </div>
          <div>
            <label>Extra Context</label>
            <input type="text" name="extra[]" />
          </div>
        </div>
        <div style="margin-top:10px">
          <label>Notes</label>
          <textarea name="note[]" rows="3"></textarea>
        </div>
        <div style="margin-top:10px"><button class="btn btn2" type="button" onclick="removeRow(this)">Remove</button></div>
      </div>

      <p>
        <button class="btn btn2" type="button" onclick="addRow()">+ Add more</button>
      </p>
      <p>
        <button class="btn" type="submit">Submit Securely</button>
      </p>
    </form>
  </div>
  <script>addRow();</script>
</body>
</html>
