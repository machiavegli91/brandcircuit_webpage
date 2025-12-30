<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

function respond(int $status, array $payload): void {
  http_response_code($status);
  echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
  exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  respond(405, ['ok' => false, 'error' => 'method_not_allowed']);
}

// Honeypot: bots fill hidden fields.
$honeypot = trim((string)($_POST['website'] ?? ''));
if ($honeypot !== '') {
  // Return success to avoid giving signal to bots.
  respond(200, ['ok' => true]);
}

$name = trim((string)($_POST['name'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$company = trim((string)($_POST['company'] ?? ''));
$message = trim((string)($_POST['message'] ?? ''));

if ($name === '' || $email === '' || $message === '') {
  respond(400, ['ok' => false, 'error' => 'missing_required_fields']);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  respond(400, ['ok' => false, 'error' => 'invalid_email']);
}

if (mb_strlen($message) < 10) {
  respond(400, ['ok' => false, 'error' => 'message_too_short']);
}

if (mb_strlen($message) > 5000) {
  respond(400, ['ok' => false, 'error' => 'message_too_long']);
}

// Basic rate limiting (best-effort): per-IP, rolling window.
$ip = (string)($_SERVER['REMOTE_ADDR'] ?? 'unknown');
$now = time();
$windowSeconds = 600;
$maxRequestsPerWindow = 8;
$bucketFile = sys_get_temp_dir() . '/brandcircuit_contact_' . preg_replace('/[^a-zA-Z0-9_.-]/', '_', $ip) . '.json';

$timestamps = [];
if (is_file($bucketFile)) {
  $raw = file_get_contents($bucketFile);
  if (is_string($raw) && $raw !== '') {
    $parsed = json_decode($raw, true);
    if (is_array($parsed)) {
      $timestamps = array_values(array_filter($parsed, 'is_int'));
    }
  }
}

$timestamps = array_values(array_filter($timestamps, static fn($t) => ($now - (int)$t) <= $windowSeconds));
if (count($timestamps) >= $maxRequestsPerWindow) {
  respond(429, ['ok' => false, 'error' => 'rate_limited']);
}

$timestamps[] = $now;
@file_put_contents($bucketFile, json_encode($timestamps));

// Email delivery (no storage). Adjust recipient if needed.
$to = 'hello@brandcircuit.de';
$subject = '[BrandCircuit] Kontaktanfrage';

$lines = [
  "Name: {$name}",
  $company !== '' ? "Firma: {$company}" : null,
  "E-Mail: {$email}",
  "IP: {$ip}",
  '',
  $message
];
$body = implode("\n", array_values(array_filter($lines, static fn($v) => $v !== null)));

$headers = [
  'MIME-Version: 1.0',
  'Content-Type: text/plain; charset=UTF-8',
  'From: BrandCircuit Website <no-reply@' . ($_SERVER['HTTP_HOST'] ?? 'brandcircuit.de') . '>',
  'Reply-To: ' . $email
];

$sent = @mail($to, $subject, $body, implode("\r\n", $headers));
if (!$sent) {
  respond(500, ['ok' => false, 'error' => 'email_failed']);
}

respond(200, ['ok' => true]);


