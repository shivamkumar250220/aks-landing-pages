<?php
/**
 * AtomCRM integration for THIS landing page only: aks-hair-transplant-generic
 *
 * mail.php calls aks_lp_crm_queue() after the lead is saved. The lead is posted to the CRM
 * after the visitor has already been redirected to thank-you.php, so a slow or failing CRM
 * never blocks the form, the e-mail or the CMS lead. The result is appended to leads_log.txt.
 *
 * Phone is required; every other field is sent only when it has a value.
 * This file holds the CRM capture URL: it must stay server-side (PHP is never served as text).
 */

const AKS_LP_CRM_ENDPOINT     = 'https://atomcrm.ai/api/capture/Quzp93Iajylbg3i5tqxmJ8NKvcuhb2A1RCYRUDFTfJ2worHK';
const AKS_LP_CRM_SOURCE_TOKEN = '6yUQelZrPfiqRg46szXBhfIMTopYsajVrivlbD8aQhe0k3pa';
const AKS_LP_CRM_LABEL        = 'aks-hair-transplant-generic';

/** Fixed hidden e-mail in the LP form: not the visitor's address, so it is never sent. */
function aks_lp_crm_placeholder_email($email)
{
    return in_array(strtolower($email), ['lead@directhairtransplant.in'], true);
}

function aks_lp_crm_clean($v, $max)
{
    $v = is_scalar($v) ? trim(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', (string) $v)) : '';
    return function_exists('mb_substr') ? mb_substr($v, 0, $max, 'UTF-8') : substr($v, 0, $max);
}

/** Digits only; leading 91 / 0 removed ("+91 98765 43210" -> "9876543210"). '' when not a phone. */
function aks_lp_crm_phone($raw)
{
    $d = preg_replace('/\D+/', '', (string) $raw);
    if (strlen($d) === 12 && substr($d, 0, 2) === '91') {
        $d = substr($d, 2);
    } elseif (strlen($d) === 11 && $d[0] === '0') {
        $d = substr($d, 1);
    }
    return (strlen($d) >= 7 && strlen($d) <= 15) ? $d : '';
}

/**
 * $post    = the form fields ($_POST)
 * $pageUrl = the LP URL the form was sent from (with its ?utm_… / gclid query when the ad added one)
 * Returns [] when there is no usable phone number.
 */
function aks_lp_crm_payload(array $post, $pageUrl)
{
    $phone = aks_lp_crm_phone(isset($post['mobile']) ? $post['mobile'] : (isset($post['phone']) ? $post['phone'] : ''));
    if ($phone === '') {
        return [];
    }
    $p = ['phone' => $phone];

    $name = aks_lp_crm_clean(isset($post['name']) ? $post['name'] : '', 190);
    if ($name !== '') {
        $p['name'] = $name;
    }
    $email = aks_lp_crm_clean(isset($post['email']) ? $post['email'] : '', 190);
    if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) && !aks_lp_crm_placeholder_email($email)) {
        $p['email'] = $email;
    }
    foreach (['city', 'state'] as $k) {
        $v = aks_lp_crm_clean(isset($post[$k]) ? $post[$k] : '', 190);
        if ($v !== '') {
            $p[$k] = $v;
        }
    }
    $comment = [];
    $concern = aks_lp_crm_clean(isset($post['concern']) ? $post['concern'] : '', 300);
    if ($concern !== '') {
        $comment[] = 'Concern: ' . $concern;
    }
    $msg = aks_lp_crm_clean(isset($post['message']) ? $post['message'] : '', 1500);
    if ($msg !== '') {
        $comment[] = $msg;
    }
    if ($comment) {
        $p['comment'] = implode("\n", $comment);
    }
    $p['source_token'] = AKS_LP_CRM_SOURCE_TOKEN;

    // Attribution: campaign parameters in the LP URL (form fields with the same name win)
    $q = [];
    parse_str((string) parse_url((string) $pageUrl, PHP_URL_QUERY), $q);
    $aliases = ['campaignid' => 'campaign_id', 'gad_campaignid' => 'campaign_id', 'adgroupid' => 'adgroup_id', 'gad_adgroupid' => 'adgroup_id', 'creative' => 'ad_id', 'adid' => 'ad_id'];
    foreach ($aliases as $from => $to) {
        if (!empty($q[$from]) && empty($q[$to])) {
            $q[$to] = $q[$from];
        }
    }
    $keys = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'utm_id',
        'gclid', 'gbraid', 'wbraid', 'fbclid', 'msclkid', 'campaign_id', 'adgroup_id', 'ad_id', 'keyword', 'referrer_url'];
    foreach ($keys as $k) {
        $v = aks_lp_crm_clean(isset($post[$k]) ? $post[$k] : (isset($q[$k]) ? $q[$k] : ''), 500);
        if ($v !== '') {
            $p[$k] = $v;
        }
    }
    foreach (['fbc' => '_fbc', 'fbp' => '_fbp'] as $k => $c) {
        $v = trim((string) (isset($_COOKIE[$c]) ? $_COOKIE[$c] : ''));
        if ($v !== '' && preg_match('/^fb\.\d\.\d+\.[\w\-.]+$/', $v)) {
            $p[$k] = $v;
        }
    }
    if (empty($p['fbc']) && !empty($p['fbclid'])) {
        $p['fbc'] = 'fb.1.' . (int) (microtime(true) * 1000) . '.' . preg_replace('/[^\w\-.]/', '', $p['fbclid']);
    }
    $lp = aks_lp_crm_clean($pageUrl, 1000);
    if ($lp !== '') {
        $p['landing_page_url'] = $lp;
    }
    $ua = (string) (isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : '');
    if ($ua !== '') {
        $p['device'] = preg_match('/iPad|Tablet/i', $ua) ? 'tablet' : (preg_match('/Mobi|Android|iPhone/i', $ua) ? 'mobile' : 'desktop');
    }
    return $p;
}

/** POST to the CRM. Returns ['ok' => bool, 'code' => int, 'body' => short result]. */
function aks_lp_crm_post(array $payload)
{
    $json = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if (function_exists('curl_init')) {
        $ch = curl_init(AKS_LP_CRM_ENDPOINT);
        curl_setopt_array($ch, [
            CURLOPT_POST => true, CURLOPT_POSTFIELDS => $json, CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Accept: application/json'],
            CURLOPT_CONNECTTIMEOUT => 5, CURLOPT_TIMEOUT => 10, CURLOPT_USERAGENT => 'AKS-Landing-Page/1.0',
        ]);
        $body = (string) curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        if ($code === 0) {
            $body = 'connection error: ' . curl_error($ch);
        }
        curl_close($ch);
    } else {
        $ctx = stream_context_create(['http' => ['method' => 'POST', 'timeout' => 10, 'ignore_errors' => true,
            'header' => "Content-Type: application/json\r\nAccept: application/json\r\n", 'content' => $json]]);
        $body = (string) @file_get_contents(AKS_LP_CRM_ENDPOINT, false, $ctx);
        $code = (isset($http_response_header[0]) && preg_match('/\s(\d{3})\s/', $http_response_header[0], $m)) ? (int) $m[1] : 0;
    }
    // AtomCRM answers HTTP 200 even when it rejects a lead: {"outcome":"rejected","reference":"…"}
    $ok = $code >= 200 && $code < 300;
    $j = json_decode($body, true);
    if (is_array($j)) {
        $outcome = strtolower(trim((string) (isset($j['outcome']) ? $j['outcome'] : (isset($j['status']) ? $j['status'] : ''))));
        if (in_array($outcome, ['rejected', 'error', 'failed', 'invalid'], true) || (isset($j['success']) && $j['success'] === false)) {
            $ok = false;
        }
        $ref = trim((string) (isset($j['reference']) ? $j['reference'] : (isset($j['id']) ? $j['id'] : '')));
        $short = trim(($outcome !== '' ? 'outcome ' . $outcome : '') . ($ref !== '' ? ', ref ' . $ref : ''));
        if ($short !== '') {
            $body = $short;
        }
    }
    return ['ok' => $ok, 'code' => $code, 'body' => substr(preg_replace('/\s+/', ' ', $body), 0, 300)];
}

/** Queue the lead: it is sent after the response (redirect) has gone to the visitor. */
function aks_lp_crm_queue(array $post, $pageUrl)
{
    $payload = aks_lp_crm_payload($post, $pageUrl);
    $phone = isset($payload['phone']) ? $payload['phone'] : '-';
    if (!$payload) {
        aks_lp_crm_log($phone, 'CRM: not sent (no valid phone number)');
        return;
    }
    register_shutdown_function(function () use ($payload, $phone) {
        if (function_exists('litespeed_finish_request')) {
            @litespeed_finish_request();
        } elseif (function_exists('fastcgi_finish_request')) {
            @fastcgi_finish_request();
        }
        try {
            $r = aks_lp_crm_post($payload);
            aks_lp_crm_log($phone, ($r['ok'] ? 'CRM: sent' : 'CRM: FAILED') . ' (HTTP ' . $r['code'] . ') ' . $r['body']);
        } catch (Throwable $e) {
            aks_lp_crm_log($phone, 'CRM: FAILED ' . $e->getMessage());
        }
    });
}

function aks_lp_crm_log($phone, $line)
{
    @file_put_contents(__DIR__ . '/leads_log.txt', date('Y-m-d H:i:s') . ' | ' . $phone . ' | ' . AKS_LP_CRM_LABEL . ' | ' . $line . "\n", FILE_APPEND | LOCK_EX);
}
