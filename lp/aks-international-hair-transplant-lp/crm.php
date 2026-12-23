<?php
/* =====================================================================
   AtomCRM lead capture – receives the LP form (JSON) and forwards it
   to AtomCRM server-side, so the capture URL / source token never
   reach the browser.
   ===================================================================== */
const ATOM_CAPTURE_URL  = 'https://atomcrm.ai/api/capture/Quzp93Iajylbg3i5tqxmJ8NKvcuhb2A1RCYRUDFTfJ2worHK';
const ATOM_SOURCE_TOKEN = '1kQhq4Q1oxiC50QTQTydhHqSKfYIpBhidbVRkSiljjKOFyrz';

/* Country (as in the form dropdown) => dialling code */
const DIAL_CODES = [
    'UAE' => '971', 'Saudi Arabia' => '966', 'Qatar' => '974', 'Oman' => '968',
    'Kuwait' => '965', 'Bahrain' => '973', 'United Kingdom' => '44', 'USA' => '1',
    'Canada' => '1', 'Australia' => '61', 'Nigeria' => '234', 'Kenya' => '254',
];

header('Content-Type: application/json; charset=utf-8');
header('X-Robots-Tag: noindex');

function out($code, $data) { http_response_code($code); echo json_encode($data); exit; }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') out(405, ['ok' => false, 'error' => 'Method not allowed']);

$in = json_decode(file_get_contents('php://input'), true);
if (!is_array($in)) out(400, ['ok' => false, 'error' => 'Invalid request']);

// Honeypot: real users never fill this hidden field
if (!empty($in['website'])) out(200, ['ok' => true]);

function clean($v, $max = 500) {
    if (!is_scalar($v)) return '';
    $v = trim(preg_replace('/[\x00-\x1F\x7F]/u', ' ', (string)$v));
    return mb_substr($v, 0, $max);
}

$name    = clean($in['name'] ?? '', 100);
$country = clean($in['country'] ?? '', 60);
if ($country !== 'Other' && !isset(DIAL_CODES[$country])) $country = 'Other';

/* Phone -> +<country code><number> */
$raw    = trim((string)($in['phone'] ?? ''));
$digits = preg_replace('/\D/', '', $raw);
if (str_starts_with($raw, '+')) {
    $intl = $digits;
} elseif (str_starts_with($digits, '00')) {
    $intl = substr($digits, 2);
} elseif (isset(DIAL_CODES[$country])) {
    $cc   = DIAL_CODES[$country];
    $intl = str_starts_with($digits, $cc) && strlen($digits) > strlen($cc) + 7 ? $digits : $cc . ltrim($digits, '0');
} else {
    out(422, ['ok' => false, 'error' => 'Please enter your WhatsApp number with country code, e.g. +971 50 123 4567.']);
}

$name = preg_replace('/\s+/', ' ', $name);
if (!preg_match("/^[A-Za-z][A-Za-z .']{1,49}$/", $name) || !preg_match('/^[1-9]\d{7,14}$/', $intl) || preg_match('/(\d)\1{7,}/', $intl)) {
    out(422, ['ok' => false, 'error' => 'Please enter your name and a valid WhatsApp number.']);
}

$payload = [
    'phone'        => '+' . $intl,
    'name'         => $name,
    'comment'      => 'Country: ' . $country . ' (AKS International hair transplant LP)',
    'source_token' => ATOM_SOURCE_TOKEN,
];

// Attribution / tracking fields passed through when present
$track = ['utm_source','utm_medium','utm_campaign','utm_term','utm_content','utm_id',
          'gclid','gbraid','wbraid','fbclid','msclkid','fbc','fbp',
          'landing_page_url','referrer_url','campaign_id','adgroup_id','ad_id','keyword','device'];
foreach ($track as $k) {
    $v = clean($in[$k] ?? '', $k === 'landing_page_url' || $k === 'referrer_url' ? 2000 : 500);
    if ($v !== '') $payload[$k] = $v;
}
if (empty($payload['device'])) {
    $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
    $payload['device'] = preg_match('/iPad|Tablet/i', $ua) ? 'tablet' : (preg_match('/Mobi|Android|iPhone/i', $ua) ? 'mobile' : 'desktop');
}

$ch = curl_init(ATOM_CAPTURE_URL);
curl_setopt_array($ch, [
    CURLOPT_POST           => true,
    CURLOPT_HTTPHEADER     => ['Content-Type: application/json', 'Accept: application/json'],
    CURLOPT_POSTFIELDS     => json_encode($payload),
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CONNECTTIMEOUT => 8,
    CURLOPT_TIMEOUT        => 15,
]);
$resp = curl_exec($ch);
$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$err  = curl_error($ch);
curl_close($ch);

/* AtomCRM answers HTTP 200 even for a rejected lead – the real result is in "outcome" */
$res     = json_decode((string)$resp, true);
$outcome = is_array($res) ? (string)($res['outcome'] ?? '') : '';

/* Private log (PHP file that exits, so it can't be read over the web). Phone is masked. */
$logLine = date('Y-m-d H:i:s') . " | HTTP $code | outcome=" . ($outcome ?: '-') . ' | ref=' . (is_array($res) ? ($res['reference'] ?? '-') : '-')
         . ' | ' . substr($payload['phone'], 0, 4) . '****' . substr($payload['phone'], -2) . ' | ' . $country
         . ($err ? " | curl: $err" : '') . ($outcome === 'captured' ? '' : ' | resp: ' . substr((string)$resp, 0, 300)) . "\n";
$logFile = __DIR__ . '/crm-log.php';
if (!is_file($logFile)) @file_put_contents($logFile, "<?php http_response_code(404); exit; ?>\n");
@file_put_contents($logFile, $logLine, FILE_APPEND | LOCK_EX);

if ($resp === false || $code < 200 || $code >= 300 || $outcome === '' || $outcome === 'rejected') {
    error_log('AtomCRM capture failed: HTTP ' . $code . ' ' . $err . ' ' . substr((string)$resp, 0, 300));
    out(502, ['ok' => false, 'error' => 'Could not submit right now. Please WhatsApp us.']);
}

out(200, ['ok' => true]);
