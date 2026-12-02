<?php
// Copy this file to config.php and fill it in. config.php is git-ignored.
// It is PHP, so even if requested directly it prints nothing.
return [
    'MAIL_TO'     => 'xtrathinktanksolutionsltd@gmail.com',

    // 'mail' = PHP mail() via your host (no password; recommended on shared hosting)
    // 'smtp' = send through Gmail (needs a Gmail App Password; host must allow outbound port 587)
    'MAIL_DRIVER' => 'mail',

    // MAIL_DRIVER 'mail': a real mailbox on YOUR domain, e.g. noreply@yourdomain.com
    'MAIL_FROM'   => 'noreply@yourdomain.com',

    // MAIL_DRIVER 'smtp' only:
    'SMTP_HOST'       => 'smtp.gmail.com',
    'SMTP_PORT'       => '587',
    'SMTP_ENCRYPTION' => 'starttls',
    'SMTP_USER'       => '',
    'SMTP_PASS'       => '',

    // Optional: absolute path for backups/rate-limit files (default: ../../xtt-data, else api/storage)
    'DATA_DIR'    => '',
];
