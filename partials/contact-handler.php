<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['mowd_contact_token'])) {
    $_SESSION['mowd_contact_token'] = bin2hex(random_bytes(32));
}

/** Redirect a form submission without leaving duplicate POST data in history. */
function mowdContactRedirect(string $status): void
{
    $path = strtok($_SERVER['REQUEST_URI'] ?? '/', '?') ?: '/';
    header('Location: ' . $path . '?contact=' . rawurlencode($status) . '#contact', true, 303);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST' || !isset($_POST['envoyer'])) {
    return;
}

$token = (string) ($_POST['contact_token'] ?? '');
$honeypot = trim((string) ($_POST['website'] ?? ''));

if (!hash_equals($_SESSION['mowd_contact_token'], $token) || $honeypot !== '') {
    mowdContactRedirect('error');
}

$name = trim((string) ($_POST['name'] ?? ''));
$email = filter_var((string) ($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$phone = trim((string) ($_POST['phone'] ?? ''));
$message = trim((string) ($_POST['message'] ?? ''));
$captchaResponse = trim((string) ($_POST['g-recaptcha-response'] ?? ''));

if ($name === '' || $email === false || $message === '' || $captchaResponse === '') {
    mowdContactRedirect($captchaResponse === '' ? 'captcha' : 'error');
}

$recaptchaSecret = getenv('MOWD_RECAPTCHA_SECRET');
if (!$recaptchaSecret) {
    mowdContactRedirect('error');
}
$verificationUrl = 'https://www.google.com/recaptcha/api/siteverify?' . http_build_query([
    'secret' => $recaptchaSecret,
    'response' => $captchaResponse,
    'remoteip' => $_SERVER['REMOTE_ADDR'] ?? '',
]);
$context = stream_context_create(['http' => ['timeout' => 8]]);
$verification = @file_get_contents($verificationUrl, false, $context);
$verificationData = is_string($verification) ? json_decode($verification) : null;

if (!is_object($verificationData) || empty($verificationData->success)) {
    mowdContactRedirect('captcha');
}

$safeName = htmlspecialchars($name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$safeEmail = htmlspecialchars((string) $email, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$safePhone = htmlspecialchars($phone, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$safeMessage = nl2br(htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));
$mailSubject = 'Message depuis mowd.fr — ' . str_replace(["\r", "\n"], '', $name);
$mailBody = <<<HTML
<p>Un nouveau message a été envoyé depuis <strong>mowd.fr</strong>.</p>
<p><strong>Nom :</strong> {$safeName}<br>
<strong>E-mail :</strong> {$safeEmail}<br>
<strong>Téléphone :</strong> {$safePhone}</p>
<p><strong>Message :</strong><br>{$safeMessage}</p>
HTML;
$headers = [
    'From: MOWD <noreply@mowd.fr>',
    'MIME-Version: 1.0',
    'Content-Type: text/html; charset=UTF-8',
];

if (!mail('contact@mowd.fr', $mailSubject, $mailBody, implode("\r\n", $headers))) {
    mowdContactRedirect('error');
}

$_SESSION['mowd_contact_token'] = bin2hex(random_bytes(32));
mowdContactRedirect('sent');
