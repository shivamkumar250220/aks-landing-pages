<?php
/* =====================================================================
   AtomCRM lead capture for the Call / WhatsApp number-first popup on
   THIS landing page only (aks-international-hair-transplant-lp).
   Mirrors crm.php's capture style, but with its own call / whatsapp
   source tokens so popup leads are distinguishable in AtomCRM from the
   main assessment form. Phone is free-form international (7-15 digits,
   optional leading +), same bounds as the main form on this page.

   TODO: replace with the real call/whatsapp CRM source tokens for this
   page before going live.
   ===================================================================== */
const ATOM_CAPTURE_URL = 'https://atomcrm.ai/api/capture/Quzp93Iajylbg3i5tqxmJ8NKvcuhb2A1RCYRUDFTfJ2worHK';
const ATOM_POPUP_TOKENS = [
    'call'     => 'TODO_REPLACE_WITH_REAL_CALL_TOKEN',
    'whatsapp' => 'TODO_REPLACE_WITH_REAL_WHATSAPP_TOKEN',
];
const POPUP_LABEL = 'AKS International hair transplant LP (popup)';

header('Content-Type: application/json; charset=utf-8');
header('X-Robots-Tag: noindex');

function out($code, $data) { http_response_code($code); echo json_encode($data); exit; }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') out(405, ['ok' => false, 'error' => 'Method not allowed']);

$in = json_decode(file_get_contents('php://input'), true);
if (!is_array($in)) out(400, ['ok' => false, 'error' => 'Invalid request']);

function clean($v, $max = 500) {
    if (!is_scalar($v)) return '';
    $v = trim(preg_replace('/[\x00-\x1F\x7F]/u', ' ', (string) $v));
    return mb_substr($v, 0, $max);
}

$cta = in_array($in['cta'] ?? '', ['call', 'whatsapp'], true) ? $in['cta'] : null;

$raw    = trim((string) ($in['phone'] ?? ''));
$digits = preg_replace('/\D/', '', $raw);
$intl   = str_starts_with($digits, '00') ? substr($digits, 2) : $digits;

if (!$cta || strlen($intl) < 7 || strlen($intl) > 15 || preg_match('/(\d)\1{7,}/', $intl)) {
    out(422, ['ok' => false, 'error' => 'invalid']);
}

$payload = [
    'phone'        => '+' . $intl,
    'comment'      => 'CTA: ' . $cta . ' popup (' . POPUP_LABEL . ')',
    'source_token' => ATOM_POPUP_TOKENS[$cta],
];

// Attribution / tracking fields passed through when present (same keys custom.js already builds for the main form)
$track = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'utm_id',
    'gclid', 'gbraid', 'wbraid', 'fbclid', 'msclkid', 'fbc', 'fbp',
    'landing_page_url', 'referrer_url', 'campaign_id', 'adgroup_id', 'ad_id', 'keyword', 'device'];
foreach ($track as $k) {
    $v = clean($in[$k] ?? '', $k === 'landing_page_url' || $k === 'referrer_url' ? 2000 : 500);
    if ($v !== '') $payload[$k] = $v;
}
if (empty($payload['landing_page_url']) && !empty($in['landing_page'])) {
    $payload['landing_page_url'] = clean($in['landing_page'], 2000);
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

$res     = json_decode((string) $resp, true);
$outcome = is_array($res) ? (string) ($res['outcome'] ?? '') : '';

$logLine = date('Y-m-d H:i:s') . " | HTTP $code | outcome=" . ($outcome ?: '-') . ' | ref=' . (is_array($res) ? ($res['reference'] ?? '-') : '-')
         . ' | ' . substr($payload['phone'], 0, 4) . '****' . substr($payload['phone'], -2) . ' | CTA: ' . $cta . ' popup'
         . ($err ? " | curl: $err" : '') . ($outcome === 'captured' ? '' : ' | resp: ' . substr((string) $resp, 0, 300)) . "\n";
$logFile = __DIR__ . '/crm-log.php';
if (!is_file($logFile)) @file_put_contents($logFile, "<?php http_response_code(404); exit; ?>\n");
@file_put_contents($logFile, $logLine, FILE_APPEND | LOCK_EX);

if ($resp === false || $code < 200 || $code >= 300 || $outcome === '' || $outcome === 'rejected') {
    error_log('AtomCRM popup capture failed (' . $cta . '): HTTP ' . $code . ' ' . $err . ' ' . substr((string) $resp, 0, 300));
    out(502, ['ok' => false]);
}

out(200, ['ok' => true]);
