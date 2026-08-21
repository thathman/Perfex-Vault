<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php
if (!function_exists('vault_admin_parse_summary')) {
    function vault_admin_parse_summary($description)
    {
        $plain = html_entity_decode((string)$description, ENT_QUOTES, 'UTF-8');
        $plain = preg_replace('/<br\s*\/?>/i', "\n", $plain);
        $plain = trim(strip_tags($plain));
        $out = [
            'type' => '',
            'label' => '',
            'note' => '',
            'server_address' => '',
            'port' => '',
            'username' => '',
            'api_provider' => '',
            'database_name' => '',
            'account_email' => '',
            'license_key' => '',
            'tags' => '',
            'extra' => '',
        ];

        foreach (preg_split('/\r\n|\r|\n/', $plain) as $line) {
            $line = trim($line);
            if ($line === '' || strpos($line, ':') === false) {
                continue;
            }
            [$key, $value] = array_map('trim', explode(':', $line, 2));
            $key = strtolower($key);
            if ($key === 'meta' && strlen($value) > 0 && $value[0] === '{') {
                $decoded = json_decode($value, true);
                if (is_array($decoded)) {
                    foreach (['api_provider','database_name','account_email','license_key','tags','extra'] as $metaKey) {
                        if (!empty($decoded[$metaKey]) && $out[$metaKey] === '') {
                            $out[$metaKey] = (string)$decoded[$metaKey];
                        }
                    }
                }
                continue;
            }
            switch ($key) {
                case 'credential type':
                    $out['type'] = $value;
                    break;
                case 'label':
                    $out['label'] = $value;
                    break;
                case 'note':
                case 'description':
                    $out['note'] = $value;
                    break;
                case 'server address':
                case 'url / login url':
                case 'registrar name or url':
                case 'service / api url (optional)':
                case 'service / url / context':
                case 'server hostname / ip':
                case 'server hostname / ip (optional)':
                case 'smtp host':
                case 'database host':
                case 'vendor url / product':
                    $out['server_address'] = $value;
                    break;
                case 'port':
                    $out['port'] = $value;
                    break;
                case 'username':
                case 'username / email':
                case 'username / account (optional)':
                case 'registrar username / email':
                case 'smtp username / email':
                case 'database username':
                case 'server username':
                case 'ssh username (optional)':
                case 'account / user (optional)':
                case 'licensed user / email (optional)':
                    $out['username'] = $value;
                    break;
                case 'api provider':
                    $out['api_provider'] = $value;
                    break;
                case 'database name':
                    $out['database_name'] = $value;
                    break;
                case 'account email':
                    $out['account_email'] = $value;
                    break;
                case 'license key':
                    $out['license_key'] = $value;
                    break;
                case 'tags':
                    $out['tags'] = $value;
                    break;
                case 'extra':
                case 'extra context':
                    $out['extra'] = $value;
                    break;
            }
        }
        return $out;
    }
}
?>
<h4 class="customer-profile-group-heading">
    <?= _l('vault'); ?>
</h4>
<div class="tw-flex tw-flex-wrap tw-gap-2 tw-items-center tw-mb-15">
    <button class="btn btn-primary" data-toggle="modal" data-target="#entryModal">
        <i class="fa-regular fa-plus tw-mr-1"></i>
        <?= _l('new_vault_entry'); ?>
    </button>
    <a href="<?php echo admin_url('vault/send_request/' . $client->userid); ?>" class="btn btn-default">
        <i class="fa-regular fa-envelope tw-mr-1"></i>
        Request credentials
    </a>
</div>
<?php if (count($vault_entries) == 0) { ?>
<p class="tw-text-neutral-500 tw-mt-1 tw-mb-0">
    <?= _l('no_vault_entries'); ?>
</p>
<?php } ?>
<?php foreach ($vault_entries as $entry) { ?>
<div
    class="tw-border tw-border-solid tw-border-neutral-200 tw-rounded-md tw-overflow-hidden tw-mb-3 last:tw-mb-0 panel-vault">
    <div class="tw-flex tw-justify-between tw-items-center tw-px-6 tw-py-3 tw-border-b tw-border-solid tw-border-neutral-200 tw-bg-neutral-50"
        id="<?= 'vaultEntryHeading-' . e($entry['id']); ?>">
        <h4 class="tw-font-semibold tw-my-0 tw-text-lg">
            <?= e($entry['server_address']); ?>
        </h4>
        <div class="tw-flex-inline tw-items-center tw-space-x-2">
            <?php if ($entry['creator'] == get_staff_user_id() || is_admin()) { ?>
            <a href="#"
                onclick="edit_vault_entry(<?= e($entry['id']); ?>); return false;"
                class="text-muted">
                <i class="fa-regular fa-pen-to-square"></i>
            </a>
            <a href="<?= admin_url('clients/vault_entry_delete/' . $entry['id']); ?>"
                class="text-muted _delete">
                <i class="fa-regular fa-trash-can"></i>
            </a>
            <?php } ?>
        </div>
    </div>
    <div id="<?= 'vaultEntry-' . $entry['id']; ?>"
        class="tw-p-6">
        <div class="row">
            <div class="col-md-6 border-right">
                <p class="tw-mb-1">
                    <b><?= _l('server_address'); ?>:
                    </b><?= e($entry['server_address']); ?>
                </p>
                <?php if (! empty($entry['port'])) { ?>
                <p class="tw-mb-1">
                    <b><?= _l('port'); ?>:</b> <?= e($entry['port']); ?>
                </p>
                <?php } ?>
                <p class="tw-mb-1">
                    <b><?= _l('vault_username'); ?>:
                    </b><?= e($entry['username']); ?>
                </p>
                <p class="tw-mb-1">
                    <b><?= _l('vault_password'); ?>:
                    </b><span class="vault-password-fake">
                        <?= str_repeat('&bull;', 10); ?>
                    </span><span class="vault-password-encrypted"></span> <a href="#"
                        class="vault-view-password mleft10" data-toggle="tooltip"
                        data-title="<?= _l('view_password'); ?>"
                        onclick="vault_re_enter_password(<?= e($entry['id']); ?>,this); return false;"><i
                            class="fa fa-lock" aria-hidden="true"></i></a>
                </p>
            </div>
            <div class="col-md-6 text-center">
                <?php $summary = vault_admin_parse_summary($entry['description'] ?? ''); ?>
                <?php if ($summary['type'] !== '' || $summary['label'] !== '' || $summary['note'] !== '' || $summary['api_provider'] !== '' || $summary['database_name'] !== '' || $summary['account_email'] !== '' || $summary['license_key'] !== '' || $summary['tags'] !== '' || $summary['extra'] !== '') { ?>
                <div class="tw-text-left">
                    <p class="tw-mb-1"><b>Short Description:</b></p>
                    <p class="tw-mb-1">Credential Type: <?= e($summary['type'] !== '' ? $summary['type'] : 'username_password'); ?></p>
                    <?php if ($summary['label'] !== '') { ?><p class="tw-mb-1">Label: <?= e($summary['label']); ?></p><?php } ?>
                    <?php if ($summary['note'] !== '') { ?><p class="tw-mb-1">Note: <?= e($summary['note']); ?></p><?php } ?>
                    <?php if ($summary['api_provider'] !== '') { ?><p class="tw-mb-1">API Provider: <?= e($summary['api_provider']); ?></p><?php } ?>
                    <?php if ($summary['database_name'] !== '') { ?><p class="tw-mb-1">Database Name: <?= e($summary['database_name']); ?></p><?php } ?>
                    <?php if ($summary['account_email'] !== '') { ?><p class="tw-mb-1">Account Email: <?= e($summary['account_email']); ?></p><?php } ?>
                    <?php if ($summary['license_key'] !== '') { ?><p class="tw-mb-1">License Key: <?= e($summary['license_key']); ?></p><?php } ?>
                    <?php if ($summary['tags'] !== '') { ?><p class="tw-mb-1">Tags: <?= e($summary['tags']); ?></p><?php } ?>
                    <?php if ($summary['extra'] !== '') { ?><p class="tw-mb-1">Extra: <?= e($summary['extra']); ?></p><?php } ?>
                </div>
                <hr />
                <?php } ?>
                <p class="text-muted">
                    <?= e(_l('vault_entry_created_from', $entry['creator_name'])); ?>
                    -
                    <span class="text-has-action" data-toggle="tooltip"
                        data-title="<?= e(_dt($entry['date_created'])); ?>">
                        <?= e(time_ago($entry['date_created'])); ?>
                    </span>
                </p>
                <p>
                    <?php if (! empty($entry['last_updated_from'])) { ?>
                <p class="text-muted no-mbot">
                    <?= _l('vault_entry_last_update', $entry['last_updated_from']); ?>
                    -
                    <span class="text-has-action" data-toggle="tooltip"
                        data-title="<?= e(_dt($entry['last_updated'])); ?>">
                        <?= e(time_ago($entry['last_updated'])); ?>
                </p>
                </span>
                <p>
                    <?php } ?>
            </div>
        </div>
    </div>
</div>
<?php } ?>
<div class="modal fade" id="entryModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <?= form_open(admin_url('clients/vault_entry_create/' . $client->userid), ['data-create-url' => admin_url('clients/vault_entry_create/' . $client->userid), 'data-update-url' => admin_url('clients/vault_entry_update')]); ?>
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">
                    <?= _l('vault_entry'); ?>
                </h4>
            </div>
            <div class="modal-body">
                <!-- fake fields are a workaround for chrome autofill getting the wrong fields -->
                <input type="text" class="fake-autofill-field" name="fakeusernameremembered" value='' tabindex="-1" />
                <input type="password" class="fake-autofill-field" name="fakepasswordremembered" value=''
                    tabindex="-1" />
                <div class="form-group">
                    <label for="credential_type" class="control-label">Credential Type</label>
                    <select id="credential_type" class="form-control">
                        <option value="username_password">Username/Password</option>
                        <option value="domain_hosting">Domain/Hosting Registrar</option>
                        <option value="api_key">API Key</option>
                        <option value="token">Token/Bearer</option>
                        <option value="server_access">Server Access</option>
                        <option value="database">Database</option>
                        <option value="ssh_key">SSH Key / Private Key</option>
                        <option value="email_smtp">Email / SMTP</option>
                        <option value="license">Software License</option>
                        <option value="other">Other Secret</option>
                    </select>
                </div>
                <div class="form-group">
                    <label id="label_title" for="label_input" class="control-label">Credential Label</label>
                    <input type="text" id="label_input" class="form-control" required>
                </div>
                <div class="form-group" data-only="domain_hosting,server_access,database,username_password,email_smtp,api_key,token,ssh_key,license,other">
                    <label id="server_title" for="server_address" class="control-label">Server / Service</label>
                    <input type="text" name="server_address" id="server_address" class="form-control">
                </div>
                <div class="form-group" data-only="database,email_smtp">
                    <label for="port" class="control-label">Port</label>
                    <input type="number" name="port" id="port" class="form-control" min="1" max="65535">
                </div>
                <div class="form-group" data-only="domain_hosting,username_password,server_access,database,email_smtp,api_key,token,ssh_key,license,other">
                    <label id="username_title" for="username" class="control-label">Username / Email</label>
                    <input type="text" name="username" id="username" class="form-control">
                </div>
                <div class="form-group">
                    <label id="secret_title" for="password" class="control-label">Secret / Password / Key</label>
                    <input type="password" name="password" id="password" class="form-control" required>
                </div>
                <div class="form-group" data-only="api_key,token">
                    <label for="meta_api_provider" class="control-label">API Provider</label>
                    <input type="text" id="meta_api_provider" class="form-control">
                </div>
                <div class="form-group" data-only="database">
                    <label for="meta_database_name" class="control-label">Database Name</label>
                    <input type="text" id="meta_database_name" class="form-control">
                </div>
                <div class="form-group" data-only="email_smtp">
                    <label for="meta_account_email" class="control-label">Account Email</label>
                    <input type="text" id="meta_account_email" class="form-control">
                </div>
                <div class="form-group" data-only="license">
                    <label for="meta_license_key" class="control-label">License Key</label>
                    <input type="text" id="meta_license_key" class="form-control">
                </div>
                <div class="form-group">
                    <label for="meta_tags" class="control-label">Tags (comma separated)</label>
                    <input type="text" id="meta_tags" class="form-control">
                </div>
                <div class="form-group">
                    <label for="meta_extra" class="control-label">Extra Context</label>
                    <input type="text" id="meta_extra" class="form-control">
                </div>
                <div id="vault_password_change_notice" class="help-block text-muted vault_password_change_notice hide">
                    <span
                        class="text-muted tw-text-sm"><?= _l('password_change_fill_notice'); ?></span>
                </div>
                <?= render_textarea('description', 'vault_description'); ?>
                <hr />
                <div class="radio radio-info">
                    <input type="radio" name="visibility" value="1" id="only_creator_visible_all" checked>
                    <label
                        for="only_creator_visible_all"><?= _l('vault_entry_visible_to_all'); ?></label>
                </div>
                <div class="radio radio-info">
                    <input type="radio" name="visibility" value="2" id="only_creator_visible_administrators">
                    <label
                        for="only_creator_visible_administrators"><?= _l('vault_entry_visible_administrators'); ?></label>
                </div>
                <div class="radio radio-info">
                    <input type="radio" name="visibility" value="3" id="only_creator_visible_me">
                    <label
                        for="only_creator_visible_me"><?= _l('vault_entry_visible_creator'); ?></label>
                </div>
                <hr />
                <div class="checkbox checkbox-info">
                    <input type="checkbox" id="share_in_projects" name="share_in_projects">
                    <label
                        for="share_in_projects"><?= _l('vault_entry_share_on_projects'); ?></label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default"
                    data-dismiss="modal"><?= _l('close'); ?></button>
                <button type="submit"
                    class="btn btn-primary"><?= _l('submit'); ?></button>
            </div>
        </div>
        <!-- /.modal-content -->
        <?= form_close(); ?>
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->
<?php $this->load->view('admin/clients/vault_confirm_password'); ?>
<?php hooks()->add_action('app_admin_footer', 'vault_form_validate');
function vault_form_validate()
{ ?>
<script>
    var $entryModal = $('#entryModal');
    function vaultTypeConfig(type) {
        var map = {
            domain_hosting: {label:'Registrar Account', labelPh:'Namecheap Main Account', server:'Registrar Name or URL', serverPh:'https://www.namecheap.com', serverRequired:true, showPort:false, username:'Registrar Username / Email', usernamePh:'domains@client.com', usernameRequired:true, secret:'Registrar Password', secretPh:'••••••••'},
            api_key: {label:'API Access Label', labelPh:'OpenAI Production Key', server:'Service URL (optional)', serverPh:'https://api.openai.com', serverRequired:false, showPort:false, username:'Account Email (optional)', usernamePh:'cto@client.com', usernameRequired:false, secret:'API Key', secretPh:'sk-live-...'},
            token: {label:'Token Label', labelPh:'GitHub Bearer Token', server:'Service URL (optional)', serverPh:'https://api.github.com', serverRequired:false, showPort:false, username:'Account/User (optional)', usernamePh:'airix-admin', usernameRequired:false, secret:'Access Token / Bearer Token', secretPh:'ghp_...'},
            database: {label:'Database Access Label', labelPh:'Production MySQL', server:'Database Host', serverPh:'db.airixmedia.com', serverRequired:true, showPort:true, username:'Database Username', usernamePh:'airix_prod_user', usernameRequired:true, secret:'Database Password', secretPh:'••••••••'},
            email_smtp: {label:'Email Account Label', labelPh:'Brevo SMTP Primary', server:'Mail Server / Host', serverPh:'smtp-relay.brevo.com', serverRequired:true, showPort:true, username:'Email Username', usernamePh:'928132002@smtp-brevo.com', usernameRequired:true, secret:'Email/SMTP Password', secretPh:'xsmtpsib-...'},
            server_access: {label:'Server Access Label', labelPh:'VPS Root Access', server:'Server Hostname / IP', serverPh:'145.223.xxx.xxx', serverRequired:true, showPort:false, username:'Server Username', usernamePh:'root', usernameRequired:true, secret:'Server Password / Private Key', secretPh:'•••••••• or -----BEGIN...'},
            ssh_key: {label:'SSH Key Label', labelPh:'Deploy Key (Prod)', server:'Server Hostname / IP (optional)', serverPh:'ssh.airixmedia.com', serverRequired:false, showPort:false, username:'SSH Username (optional)', usernamePh:'ubuntu', usernameRequired:false, secret:'Private Key / Passphrase', secretPh:'-----BEGIN OPENSSH PRIVATE KEY-----'},
            username_password: {label:'Credential Label', labelPh:'WordPress Admin', server:'URL / Login URL', serverPh:'https://clientsite.com/wp-admin', serverRequired:true, showPort:false, username:'Username / Email', usernamePh:'admin@client.com', usernameRequired:true, secret:'Password', secretPh:'••••••••'},
            license: {label:'License Label', labelPh:'cPanel License', server:'Vendor URL (optional)', serverPh:'https://verify.cpanel.net', serverRequired:false, showPort:false, username:'Licensed User/Email (optional)', usernamePh:'owner@client.com', usernameRequired:false, secret:'License Secret / Password', secretPh:'LIC-XXXX-XXXX'},
            other: {label:'Credential Label', labelPh:'Internal Tool Access', server:'Service / URL / Context', serverPh:'https://internal.client.com', serverRequired:false, showPort:false, username:'Username / Account (optional)', usernamePh:'ops_user', usernameRequired:false, secret:'Secret Value', secretPh:'paste secret value'}
        };
        return map[type] || map.other;
    }
    function applyTypeUI() {
        var type = $('#credential_type').val() || 'other';
        var cfg = vaultTypeConfig(type);
        $('#label_title').text(cfg.label);
        $('#label_input').attr('placeholder', cfg.labelPh);
        $('#server_title').text(cfg.server);
        $('#server_address').attr('placeholder', cfg.serverPh);
        $('#username_title').text(cfg.username);
        $('#username').attr('placeholder', cfg.usernamePh);
        $('#secret_title').text(cfg.secret);
        $('#password').attr('placeholder', cfg.secretPh);
        $entryModal.find('[data-only]').each(function() {
            var allowed = ($(this).attr('data-only') || '').split(',');
            $(this).toggle(allowed.indexOf(type) > -1);
        });
        var $form = $entryModal.find('form');
        $form.find('#server_address').rules('remove');
        $form.find('#username').rules('remove');
        $form.find('#port').rules('remove');
        if (cfg.serverRequired) {
            $form.find('#server_address').rules('add', {required: true});
        }
        if (cfg.usernameRequired) {
            $form.find('#username').rules('add', {required: true});
        }
    }
    function parseMetaFromDescription(raw) {
        var clean = $('<div/>').html(raw || '').text();
        var out = {type: 'username_password', label: '', note: '', server_address: '', port: '', username: '', meta: {}};
        clean = clean.replace(/\r\n/g, '\n').replace(/\r/g, '\n');
        clean.split('\n').forEach(function(line) {
            line = $.trim(line || '');
            if (!line || line.indexOf(':') === -1) return;
            var parts = line.split(':');
            var key = $.trim(parts.shift()).toLowerCase();
            var value = $.trim(parts.join(':'));
            if (key === 'credential type') { out.type = value; return; }
            if (key === 'label') { out.label = value; return; }
            if (key === 'note' || key === 'description') { out.note = value; return; }
            if (key === 'server address' || key === 'url / login url' || key === 'registrar name or url' || key === 'service / api url (optional)' || key === 'service / url / context' || key === 'server hostname / ip' || key === 'server hostname / ip (optional)' || key === 'smtp host' || key === 'database host' || key === 'vendor url / product') { out.server_address = value; return; }
            if (key === 'port') { out.port = value; return; }
            if (key === 'username' || key === 'username / email' || key === 'username / account (optional)' || key === 'registrar username / email' || key === 'smtp username / email' || key === 'database username' || key === 'server username' || key === 'ssh username (optional)' || key === 'account / user (optional)' || key === 'licensed user / email (optional)') { out.username = value; return; }
            if (key === 'meta' && value.charAt(0) === '{') {
                try { out.meta = JSON.parse(value); } catch (e) {}
                return;
            }
            if (key === 'api provider') { out.meta.api_provider = value; return; }
            if (key === 'database name') { out.meta.database_name = value; return; }
            if (key === 'account email') { out.meta.account_email = value; return; }
            if (key === 'license key') { out.meta.license_key = value; return; }
            if (key === 'tags') { out.meta.tags = value; return; }
            if (key === 'extra' || key === 'extra context') { out.meta.extra = value; return; }
        });
        return out;
    }
    function buildDescription() {
        var type = $('#credential_type').val() || 'other';
        var label = $.trim($('#label_input').val() || '');
        var note = $.trim($('#description').val() || '');
        var serverAddress = $.trim($('#server_address').val() || '');
        var port = $.trim($('#port').val() || '');
        var username = $.trim($('#username').val() || '');
        var apiProvider = $.trim($('#meta_api_provider').val() || '');
        var databaseName = $.trim($('#meta_database_name').val() || '');
        var accountEmail = $.trim($('#meta_account_email').val() || '');
        var licenseKey = $.trim($('#meta_license_key').val() || '');
        var tags = $.trim($('#meta_tags').val() || '');
        var extra = $.trim($('#meta_extra').val() || '');
        var cfg = vaultTypeConfig(type);
        var lines = ['Credential Type: ' + type];
        if (label !== '') lines.push('Label: ' + label);
        if (serverAddress !== '') lines.push(cfg.server + ': ' + serverAddress);
        if (port !== '' && cfg.showPort) lines.push('Port: ' + port);
        if (username !== '') lines.push('Username: ' + username);
        if (note !== '') lines.push('Note: ' + note);
        if (apiProvider !== '') lines.push('API Provider: ' + apiProvider);
        if (databaseName !== '') lines.push('Database Name: ' + databaseName);
        if (accountEmail !== '') lines.push('Account Email: ' + accountEmail);
        if (licenseKey !== '') lines.push('License Key: ' + licenseKey);
        if (tags !== '') lines.push('Tags: ' + tags);
        if (extra !== '') lines.push('Extra: ' + extra);
        $('#description').val(lines.join('\n'));
    }
    $(function() {

        appValidateForm($entryModal.find('form'), {
            password: 'required',
        });
        $('#credential_type').on('change', applyTypeUI);
        applyTypeUI();
        $entryModal.find('form').on('submit', function() {
            buildDescription();
        });
        setTimeout(function() {
            $($entryModal.find('form')).trigger('reinitialize.areYouSure');
        }, 1000)
        $entryModal.on('hidden.bs.modal', function() {
            var $form = $entryModal.find('form');
            $form.attr('action', $form.data('create-url'));
            $form.find('input[type="text"]').val('');
            $form.find('input[type="number"]').val('');
            $form.find('input[type="radio"]:first').prop('checked', true);
            $form.find('textarea').val('');
            $form.find('#credential_type').val('username_password');
            $form.find('#label_input,#meta_api_provider,#meta_database_name,#meta_account_email,#meta_license_key,#meta_tags,#meta_extra').val('');
            $('#vault_password_change_notice').addClass('hide');
            $form.find('#password').rules('add', {
                required: true
            });
            $form.find('#password').parents().find('.req').removeClass('hide');
            $form.find('#share_in_projects').prop('checked', false);
            applyTypeUI();
        });
    });

    function edit_vault_entry(id) {
        $.get(admin_url + 'clients/get_vault_entry/' + id, function(response) {
            var $form = $entryModal.find('form');
            var parsed = parseMetaFromDescription(response.description || '');
            $form.attr('action', $form.data('update-url') + '/' + id);
            $form.find('#server_address').val(response.server_address || parsed.server_address || '');
            $form.find('#port').val(response.port || parsed.port || '');
            $form.find('#username').val(response.username || parsed.username || '');
            $form.find('#description').val(parsed.note || '');
            $form.find('#credential_type').val(parsed.type || 'username_password');
            $form.find('#label_input').val(parsed.label || '');
            $form.find('#meta_api_provider').val((parsed.meta || {}).api_provider || '');
            $form.find('#meta_database_name').val((parsed.meta || {}).database_name || '');
            $form.find('#meta_account_email').val((parsed.meta || {}).account_email || '');
            $form.find('#meta_license_key').val((parsed.meta || {}).license_key || '');
            $form.find('#meta_tags').val((parsed.meta || {}).tags || '');
            $form.find('#meta_extra').val((parsed.meta || {}).extra || '');
            $form.find('#password').rules('remove');
            $form.find('#password').parents().find('.req').addClass('hide');
            $form.find('input[value="' + response.visibility + '"]').prop('checked', true);
            $form.find('#share_in_projects').prop('checked', (response.share_in_projects == 1 ? true : false));
            $('#vault_password_change_notice').removeClass('hide');
            applyTypeUI();
            $entryModal.modal('show');
        }, 'json');
    }
</script>
<?php } ?>
