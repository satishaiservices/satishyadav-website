<?php
declare(strict_types=1);

/**
 * Er. Satish Yadav — Cyber-Hardened Contact Form Handler
 * Enforces POST, CSRF, Honeypot, Session+IP Rate Limiting, reCAPTCHA v3,
 * Anti-Injection Filtering, MX Verification, and Domain-Aligned PHPMailer SMTP.
 */

header('Content-Type: application/json; charset=UTF-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

/**
 * Emit a JSON response and terminate execution cleanly.
 */
function respondJson(int $statusCode, bool $success, string $message): never
{
    http_response_code($statusCode);
    echo json_encode(
        [
            'success' => $success,
            'message' => $message,
        ],
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    );
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    respondJson(405, false, 'Method not allowed. Only POST requests are accepted.');
}

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/assets/vendor/phpmailer/src/Exception.php';
require_once __DIR__ . '/assets/vendor/phpmailer/src/PHPMailer.php';
require_once __DIR__ . '/assets/vendor/phpmailer/src/SMTP.php';

use PHPMailer\PHPMailer\Exception as PHPMailerException;
use PHPMailer\PHPMailer\PHPMailer;

// Hardened PHP Session Initialization
$isHttps = (
    (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off')
    || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower((string) $_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https')
    || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443)
);

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Strict');

    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'domain'   => '',
        'secure'   => $isHttps,
        'httponly' => true,
        'samesite' => 'Strict',
    ]);

    session_start();
}

// 1. CSRF Token Verification
$postedCsrf = (string) ($_POST['csrf_token'] ?? '');
$sessionCsrf = (string) ($_SESSION['csrf_token'] ?? '');

if ($postedCsrf === '' || $sessionCsrf === '' || !hash_equals($sessionCsrf, $postedCsrf)) {
    respondJson(403, false, 'Security token mismatch. Please refresh the page and submit the form again.');
}

// 2. Hidden Honeypot Verification
$honeypot = trim((string) ($_POST['company_fax'] ?? ''));
if ($honeypot !== '') {
    respondJson(400, false, 'Automated submission detected and rejected.');
}

// 3. Session & IP Rate Limiting (Max 3 submissions per 15 minutes)
const RATE_LIMIT_MAX = 3;
const RATE_LIMIT_WINDOW = 900; // 15 minutes in seconds

$now = time();
$clientIp = (string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');

$sessionHits = array_values(array_filter(
    is_array($_SESSION['contact_rate_hits'] ?? null) ? $_SESSION['contact_rate_hits'] : [],
    static fn ($ts): bool => is_int($ts) && ($now - $ts) < RATE_LIMIT_WINDOW
));

if (count($sessionHits) >= RATE_LIMIT_MAX) {
    respondJson(429, false, 'Rate limit exceeded. You may send up to 3 inquiries every 15 minutes. Please try again shortly.');
}

$ipRateFile = rtrim(sys_get_temp_dir(), DIRECTORY_SEPARATOR)
    . DIRECTORY_SEPARATOR
    . 'sy_contact_rl_' . hash('sha256', $clientIp) . '.json';

$ipHits = [];
$ipFp = @fopen($ipRateFile, 'c+');
if ($ipFp !== false && flock($ipFp, LOCK_EX)) {
    $rawRate = stream_get_contents($ipFp);
    $decodedRate = is_string($rawRate) && $rawRate !== '' ? json_decode($rawRate, true) : [];
    if (is_array($decodedRate)) {
        $ipHits = array_values(array_filter(
            $decodedRate,
            static fn ($ts): bool => is_int($ts) && ($now - $ts) < RATE_LIMIT_WINDOW
        ));
    }

    if (count($ipHits) >= RATE_LIMIT_MAX) {
        flock($ipFp, LOCK_UN);
        fclose($ipFp);
        respondJson(429, false, 'Too many requests from your network address. Please wait 15 minutes before submitting again.');
    }

    // Record current attempt in both IP file and session to prevent brute-force bursts
    $ipHits[] = $now;
    ftruncate($ipFp, 0);
    rewind($ipFp);
    fwrite($ipFp, (string) json_encode($ipHits));
    fflush($ipFp);
    flock($ipFp, LOCK_UN);
    fclose($ipFp);
} elseif ($ipFp !== false) {
    fclose($ipFp);
}

$sessionHits[] = $now;
$_SESSION['contact_rate_hits'] = $sessionHits;

// 4. Google reCAPTCHA v3 Verification
$recaptchaToken = trim((string) ($_POST['recaptcha_token'] ?? ''));
if ($recaptchaToken === '') {
    respondJson(400, false, 'Missing reCAPTCHA verification token. Please refresh and try again.');
}

if (!function_exists('curl_init')) {
    error_log('cURL extension is not enabled on this PHP runtime.');
    respondJson(500, false, 'Server verification dependency is unavailable.');
}

$ch = curl_init('https://www.google.com/recaptcha/api/siteverify');
curl_setopt_array($ch, [
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => http_build_query([
        'secret'   => RECAPTCHA_SECRET_KEY,
        'response' => $recaptchaToken,
        'remoteip' => $clientIp,
    ]),
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT        => 10,
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_SSL_VERIFYHOST => 2,
]);

$recaptchaRaw = curl_exec($ch);
$recaptchaHttpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlErr = curl_error($ch);
curl_close($ch);

if ($recaptchaRaw === false || $recaptchaHttpCode !== 200) {
    error_log('reCAPTCHA cURL failure: HTTP ' . $recaptchaHttpCode . ' ' . $curlErr);
    respondJson(502, false, 'Unable to verify security challenge with Google reCAPTCHA. Please try again.');
}

$recaptchaData = json_decode((string) $recaptchaRaw, true);
if (
    !is_array($recaptchaData)
    || ($recaptchaData['success'] ?? false) !== true
    || ($recaptchaData['action'] ?? '') !== 'contact_form'
    || (float) ($recaptchaData['score'] ?? 0.0) < 0.5
) {
    respondJson(403, false, 'Automated traffic suspected by reCAPTCHA v3 verification. Submission declined.');
}

// 5. Input Extraction, Anti-Injection Filtering & Sanitization
$rawName    = trim((string) ($_POST['name'] ?? ''));
$rawEmail   = trim((string) ($_POST['email'] ?? ''));
$rawContact = trim((string) ($_POST['contact'] ?? ''));
$rawSubject = trim((string) ($_POST['subject'] ?? ''));
$rawMessage = trim((string) ($_POST['message'] ?? ''));

$fieldsToScan = [
    'Name'    => $rawName,
    'Email'   => $rawEmail,
    'Contact' => $rawContact,
    'Subject' => $rawSubject,
    'Message' => $rawMessage,
];

$maliciousPatterns = [
    '/<[^>]*>/',
    '/<script\b/i',
    '/<\?/',
    '/javascript\s*:/i',
    '/on(?:error|load|click|mouseover|focus|submit)\s*=/i',
    '/\b(?:eval|system|exec|shell_exec|passthru|proc_open)\s*\(/i',
    '/\bUNION\s+(?:ALL\s+)?SELECT\b/i',
    '/\bDROP\s+TABLE\b/i',
    '/\bOR\s+[\'"]?\d+[\'"]?\s*=\s*[\'"]?\d+/i',
    '/;--/',
    '/--/',
];

foreach ($fieldsToScan as $fieldLabel => $fieldVal) {
    if ($fieldVal === '') {
        continue;
    }
    foreach ($maliciousPatterns as $pattern) {
        if (preg_match($pattern, $fieldVal) === 1) {
            respondJson(
                400,
                false,
                "Invalid input in {$fieldLabel}: HTML tags, scripts, PHP tags, or SQL injection patterns are not permitted."
            );
        }
    }
}

/**
 * Strip CR/LF and URL-encoded newline sequences to prevent SMTP header injection.
 */
function stripHeaderNewlines(string $value): string
{
    $cleaned = preg_replace('/[\r\n]+|%0a|%0d/i', '', $value);
    return trim((string) $cleaned);
}

$cleanName    = stripHeaderNewlines($rawName);
$cleanEmail   = stripHeaderNewlines($rawEmail);
$cleanContact = stripHeaderNewlines($rawContact);
$cleanSubject = stripHeaderNewlines($rawSubject);
$cleanMessage = str_replace(["\r\n", "\r"], "\n", $rawMessage);

if (mb_strlen($cleanName, 'UTF-8') < 2 || mb_strlen($cleanName, 'UTF-8') > 100) {
    respondJson(400, false, 'Please enter a valid Name between 2 and 100 characters.');
}

if (mb_strlen($cleanContact, 'UTF-8') < 7 || mb_strlen($cleanContact, 'UTF-8') > 30 || preg_match('/^[+\d()\s-]{7,30}$/', $cleanContact) !== 1) {
    respondJson(400, false, 'Please provide a valid Contact number (7 to 30 characters).');
}

if (mb_strlen($cleanSubject, 'UTF-8') < 4 || mb_strlen($cleanSubject, 'UTF-8') > 160) {
    respondJson(400, false, 'Please enter a Subject between 4 and 160 characters.');
}

if ($cleanMessage !== '' && mb_strlen($cleanMessage, 'UTF-8') > 3000) {
    respondJson(400, false, 'Message must not exceed 3000 characters.');
}

if ($cleanEmail === '' || filter_var($cleanEmail, FILTER_VALIDATE_EMAIL) === false) {
    respondJson(400, false, 'Please provide a valid Email address.');
}

$emailParts = explode('@', $cleanEmail);
$emailDomain = strtolower((string) end($emailParts));
if (function_exists('idn_to_ascii') && $emailDomain !== '') {
    $asciiDomain = idn_to_ascii($emailDomain, IDNA_DEFAULT, INTL_IDNA_VARIANT_UTS46);
    if (is_string($asciiDomain) && $asciiDomain !== '') {
        $emailDomain = $asciiDomain;
    }
}

if ($emailDomain === '' || !checkdnsrr($emailDomain, 'MX')) {
    respondJson(400, false, 'The sender email domain does not appear to have valid MX mail records.');
}

// Escape all values for safe HTML email embedding
$safeName    = htmlspecialchars($cleanName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$safeEmail   = htmlspecialchars($cleanEmail, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$safeContact = htmlspecialchars($cleanContact, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$safeSubject = htmlspecialchars($cleanSubject, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$messageForTemplate = $cleanMessage !== '' ? $cleanMessage : '(No additional message provided)';
$safeMessage = nl2br(htmlspecialchars($messageForTemplate, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'), false);
$safeIp      = htmlspecialchars($clientIp, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$safeTime    = htmlspecialchars(gmdate('Y-m-d H:i:s') . ' UTC', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$safeScore   = htmlspecialchars(number_format((float) $recaptchaData['score'], 2), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

$htmlBody = <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Portfolio Inquiry</title>
</head>
<body style="margin:0;padding:24px;background-color:#FAF6F1;font-family:Segoe UI,Roboto,Arial,sans-serif;color:#23150E;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:640px;margin:0 auto;background-color:#FFFFFF;border:1px solid #E2D3C1;border-radius:10px;overflow:hidden;">
        <tr>
            <td style="padding:20px 24px;background-color:#4A2C1D;color:#FAF6F1;">
                <h1 style="margin:0;font-size:18px;font-weight:700;">SatishYadav.in &mdash; New Portfolio Inquiry</h1>
                <p style="margin:4px 0 0;font-size:12px;color:#E6CCB2;">Received on {$safeTime} &bull; reCAPTCHA v3 Score: {$safeScore}</p>
            </td>
        </tr>
        <tr>
            <td style="padding:24px;">
                <table role="presentation" width="100%" cellpadding="8" cellspacing="0" style="border-collapse:collapse;font-size:14px;">
                    <tr>
                        <td style="width:150px;font-weight:700;border-bottom:1px solid #E2D3C1;color:#5C4334;">Name</td>
                        <td style="border-bottom:1px solid #E2D3C1;">{$safeName}</td>
                    </tr>
                    <tr>
                        <td style="font-weight:700;border-bottom:1px solid #E2D3C1;color:#5C4334;">Email</td>
                        <td style="border-bottom:1px solid #E2D3C1;"><a href="mailto:{$safeEmail}" style="color:#8B5A2B;text-decoration:none;">{$safeEmail}</a></td>
                    </tr>
                    <tr>
                        <td style="font-weight:700;border-bottom:1px solid #E2D3C1;color:#5C4334;">Contact</td>
                        <td style="border-bottom:1px solid #E2D3C1;">{$safeContact}</td>
                    </tr>
                    <tr>
                        <td style="font-weight:700;border-bottom:1px solid #E2D3C1;color:#5C4334;">Subject</td>
                        <td style="border-bottom:1px solid #E2D3C1;">{$safeSubject}</td>
                    </tr>
                    <tr>
                        <td style="font-weight:700;vertical-align:top;border-bottom:1px solid #E2D3C1;color:#5C4334;">Message</td>
                        <td style="border-bottom:1px solid #E2D3C1;line-height:1.6;">{$safeMessage}</td>
                    </tr>
                    <tr>
                        <td style="font-weight:700;color:#5C4334;font-size:12px;">Client IP</td>
                        <td style="color:#5C4334;font-size:12px;">{$safeIp}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
HTML;

$plainTextBody = "New Portfolio Inquiry — SatishYadav.in\n"
    . "========================================\n"
    . "Name: {$cleanName}\n"
    . "Email: {$cleanEmail}\n"
    . "Contact: {$cleanContact}\n"
    . "Subject: {$cleanSubject}\n"
    . "Timestamp: " . gmdate('Y-m-d H:i:s') . " UTC\n"
    . "reCAPTCHA Score: " . number_format((float) $recaptchaData['score'], 2) . "\n"
    . "Client IP: {$clientIp}\n\n"
    . "Message:\n{$messageForTemplate}\n";

// 6. Send via Authenticated PHPMailer SMTP
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = SMTP_HOST;
    $mail->SMTPAuth   = true;
    $mail->Username   = SMTP_USER;
    $mail->Password   = SMTP_PASS;
    $mail->SMTPSecure = (strtolower(SMTP_SECURE) === 'ssl')
        ? PHPMailer::ENCRYPTION_SMTPS
        : PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = SMTP_PORT;
    $mail->CharSet    = 'UTF-8';
    $mail->Timeout    = 15;

    // Domain-aligned sender for SPF, DKIM & DMARC alignment
    $mail->setFrom('hello@satishyadav.in', 'SatishYadav.in Contact Form');
    $mail->addAddress(MAIL_TO, MAIL_TO_NAME);
    $mail->addReplyTo($cleanEmail, $cleanName);

    $mail->isHTML(true);
    $mail->Subject = '[SatishYadav.in] ' . $cleanSubject;
    $mail->Body    = $htmlBody;
    $mail->AltBody = $plainTextBody;

    $mail->send();

    respondJson(200, true, 'Thank you! Your message has been securely delivered to Er. Satish Yadav.');
} catch (PHPMailerException $e) {
    error_log('PHPMailer delivery error: ' . $e->getMessage());
    respondJson(500, false, 'Your inquiry passed validation, but the mail server could not deliver it right now. Please try again later.');
} catch (\Throwable $e) {
    error_log('Unexpected send-mail error: ' . $e->getMessage());
    respondJson(500, false, 'An unexpected server error occurred while processing your inquiry.');
}
