<?php
/**
 * AtomCRM capture for the Call / WhatsApp number-first popup on this landing page only
 * (aks-hair-transplant-generic). The popup posts here as JSON before opening tel:/wa.me.
 *
 * Reuses crm.php's attribution builder so the popup gets the same utm, gclid, gbraid,
 * wbraid, fbclid, msclkid, campaign_id, adgroup_id, ad_id, keyword, device, fbc, fbp
 * capture as the main lead form -- parsed straight from the landing page URL the visitor
 * sent, so whatever query string the ad added is tracked without listing each param here.
 *
 * TODO: replace with the real call/whatsapp CRM source tokens for this page before going live.
 */

require __DIR__ . '/crm.php';

const AKS_POPUP_CRM_TOKENS = [
    'call'     => 'TODO_REPLACE_WITH_REAL_CALL_TOKEN',
    'whatsapp' => 'TODO_REPLACE_WITH_REAL_WHATSAPP_TOKEN',
];
const AKS_POPUP_LABEL = 'aks-hair-transplant-generic (popup)';

header('Content-Type: application/json; charset=utf-8');
header('X-Robots-Tag: noindex');

function aks_popup_out($code, $data) { http_response_code($code); echo json_encode($data); exit; }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') aks_popup_out(405, ['ok' => false, 'error' => 'Method not allowed']);

$in = json_decode(file_get_contents('php://input'), true);
if (!is_array($in)) aks_popup_out(400, ['ok' => false, 'error' => 'Invalid request']);

$cta = in_array(isset($in['cta']) ? $in['cta'] : '', ['call', 'whatsapp'], true) ? $in['cta'] : null;

$phone = preg_replace('/\D/', '', (string) (isset($in['phone']) ? $in['phone'] : ''));
if (strlen($phone) === 12 && substr($phone, 0, 2) === '91') $phone = substr($phone, 2);
if (strlen($phone) === 11 && $phone[0] === '0') $phone = substr($phone, 1);

if (!$cta || !preg_match('/^[6-9]\d{9}$/', $phone) || preg_match('/(\d)\1{7,}/', $phone)) {
    aks_popup_out(422, ['ok' => false, 'error' => 'invalid']);
}

$pageUrl = (string) (isset($in['landing_page']) ? $in['landing_page'] : '');
$payload = aks_lp_crm_payload(array_merge($in, ['mobile' => $phone]), $pageUrl);
if (!$payload) {
    aks_popup_out(422, ['ok' => false, 'error' => 'invalid']);
}

$payload['source_token'] = AKS_POPUP_CRM_TOKENS[$cta];
$note = 'CTA: ' . $cta . ' popup | ' . AKS_POPUP_LABEL;
$payload['comment'] = isset($payload['comment']) ? ($note . "\n" . $payload['comment']) : $note;

$r = aks_lp_crm_post($payload);
aks_lp_crm_log($phone, ($r['ok'] ? 'CRM: sent' : 'CRM: FAILED') . ' (HTTP ' . $r['code'] . ') ' . $r['body'] . ' | CTA: ' . $cta . ' popup');

if (!$r['ok']) {
    error_log('AKS popup CRM capture failed (' . $cta . '): HTTP ' . $r['code'] . ' ' . $r['body']);
    aks_popup_out(502, ['ok' => false]);
}

aks_popup_out(200, ['ok' => true]);
