<?php
// Copy this file to config.php and fill it in. config.php is git-ignored.
// It is PHP, so even if requested directly it prints nothing.
return [
    'MAIL_TO'     => 'xtrathinktanksolutionsltd@gmail.com',

    // 'smtp' = send through the mailbox you created on your hosting (recommended)
    // 'mail' = PHP mail() via the host, no login (set MAIL_FROM to a mailbox on your domain)
    'MAIL_DRIVER' => 'smtp',
    'MAIL_FROM'   => '',                       // only used by the 'mail' driver

    // The mailbox created in cPanel, e.g. noreply@yourdomain.com. Mail is sent FROM this
    // address to MAIL_TO; visitors' replies still go to the visitor (Reply-To).
    'SMTP_USER'       => 'noreply@yourdomain.com',
    'SMTP_PASS'       => '',
    // Find these in cPanel > Email Accounts > Connect Devices ("Mail Client Manual Settings").
    // Usually mail.yourdomain.com. If you get a certificate error, use the server hostname shown there.
    'SMTP_HOST'       => 'mail.yourdomain.com',
    'SMTP_PORT'       => '465',                // 465 with 'ssl', or 587 with 'starttls'
    'SMTP_ENCRYPTION' => 'ssl',

    // Optional: absolute path for backups/rate-limit files (default: ../../xtt-data, else api/storage)
    'DATA_DIR'    => '',
];
