<?php
declare(strict_types=1);

/**
 * Er. Satish Yadav — Secure Configuration File
 * Protected against direct HTTP access.
 */
if (basename($_SERVER['PHP_SELF'] ?? '') === 'config.php') {
    http_response_code(403);
    exit('Forbidden');
}

// Google reCAPTCHA v3 Secret Key
define('RECAPTCHA_SECRET_KEY', '6LdSRz4uAAAAAIo3QaLdN-ntIE11FfzkKsVv6DFR');

// MilesWeb cPanel Authenticated SMTP Settings
define('SMTP_HOST', 'mail.satishyadav.in');
define('SMTP_PORT', 465);
define('SMTP_SECURE', 'ssl');
define('SMTP_USER', 'hello@satishyadav.in');
define('SMTP_PASS', 'REPLACE_WITH_YOUR_CPANEL_EMAIL_PASSWORD');

// Recipient Settings
define('MAIL_TO', 'hello@satishyadav.in');
define('MAIL_TO_NAME', 'Er. Satish Yadav');
