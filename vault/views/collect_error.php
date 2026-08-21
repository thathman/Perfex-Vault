<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Link Unavailable</title>
  <style>
    body{font-family:Arial,sans-serif;background:#f7f8fb;margin:0;padding:24px;color:#111}
    .wrap{max-width:760px;margin:0 auto;background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:22px}
    .err{color:#991b1b;background:#fee2e2;border:1px solid #fca5a5;padding:12px;border-radius:8px}
    .btn{display:inline-block;margin-top:12px;background:#2563eb;color:#fff;text-decoration:none;border-radius:8px;padding:10px 14px}
    .btn2{display:inline-block;margin-top:12px;margin-left:8px;background:#fff;color:#111;border:1px solid #cbd5e1;text-decoration:none;border-radius:8px;padding:10px 14px}
  </style>
</head>
<body>
  <div class="wrap">
    <h2>Secure Link Unavailable</h2>
    <div class="err"><?php echo html_escape($message); ?></div>
    <p>You can still add credentials manually from your client portal.</p>
    <a class="btn" href="<?php echo html_escape($portal_url); ?>">Go To Client Portal</a>
    <a class="btn2" href="<?php echo site_url('authentication'); ?>">Sign In</a>
  </div>
</body>
</html>
