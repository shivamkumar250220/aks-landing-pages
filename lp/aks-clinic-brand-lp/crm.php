<?php
/* =====================================================================
   AtomCRM lead capture – receives the LP form (JSON) and forwards it
   to AtomCRM server-side, so the capture URL / source token never
   reach the browser.
   ===================================================================== */
const ATOM_CAPTURE_URL  = 'https://atomcrm.ai/api/capture/Quzp93Iajylbg3i5tqxmJ8NKvcuhb2A1RCYRUDFTfJ2worHK';
const ATOM_SOURCE_TOKEN = 'k2ag9kFYMGKxxsv7tAwePzWO6oxUFR8IbajKNcCJHnik79Qp';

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

$name  = clean($in['name'] ?? '', 100);
$phone = preg_replace('/\D/', '', (string)($in['phone'] ?? ''));
if (strlen($phone) === 12 && str_starts_with($phone, '91')) $phone = substr($phone, 2);
if (strlen($phone) === 11 && $phone[0] === '0') $phone = substr($phone, 1);

$name = preg_replace('/\s+/', ' ', $name);
if (!preg_match("/^[A-Za-z][A-Za-z .']{1,49}$/", $name) || !preg_match('/^[6-9]\d{9}$/', $phone) || preg_match('/(\d)\1{7,}/', $phone)) {
    out(422, ['ok' => false, 'error' => 'Please enter your name and a valid 10-digit mobile number.']);
}

$concern = clean($in['concern'] ?? '', 100);

$payload = [
    'phone'        => $phone,
    'name'         => $name,
    'comment'      => $concern !== '' ? 'Concern: ' . $concern . ' (AKS Clinic brand LP)' : 'AKS Clinic brand LP',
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
         . ' | ' . substr($payload['phone'], 0, 2) . '****' . substr($payload['phone'], -2)
         . ($err ? " | curl: $err" : '') . ($outcome === 'captured' ? '' : ' | resp: ' . substr((string)$resp, 0, 300)) . "\n";
$logFile = __DIR__ . '/crm-log.php';
if (!is_file($logFile)) @file_put_contents($logFile, "<?php http_response_code(404); exit; ?>\n");
@file_put_contents($logFile, $logLine, FILE_APPEND | LOCK_EX);

if ($resp === false || $code < 200 || $code >= 300 || $outcome === '' || $outcome === 'rejected') {
    error_log('AtomCRM capture failed: HTTP ' . $code . ' ' . $err . ' ' . substr((string)$resp, 0, 300));
    out(502, ['ok' => false, 'error' => 'Could not submit right now. Please call or WhatsApp us.']);
}

out(200, ['ok' => true]);
