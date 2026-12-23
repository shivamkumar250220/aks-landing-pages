<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$name    = htmlspecialchars(trim($_POST['name'] ?? ''));
$email   = htmlspecialchars(trim($_POST['email'] ?? ''));
$mobile  = preg_replace('/\D/', '', $_POST['mobile'] ?? '');
$concern = htmlspecialchars(trim($_POST['concern'] ?? ''));
$message = htmlspecialchars(trim($_POST['message'] ?? ''));
$page    = 'https://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']) . '/';

if (strlen($name) < 2 || !preg_match('/^[6-9]\d{9}$/', $mobile) || $concern === '') {
    header('Location: index.php#lead');
    exit;
}

// Spam filter shared with the website (public_html/inc/aks-antispam.php): links, spam words, foreign script, flood
$aksSpam = '';
$aksGuard = dirname(__DIR__, 3) . '/public_html/inc/aks-antispam.php';
if (is_file($aksGuard)) {
    require_once $aksGuard;
    $aksSpam = aks_spam_reason($_POST);
}

// Record the lead BEFORE any e-mail is attempted: CMS admin -> Leads (with the page) + leads_log.txt
require_once dirname(__DIR__, 3) . '/public_html/inc/aks-smtp.php';
$leadPost = $_POST;
$leadPost['message'] = trim('Concern: ' . (string) ($_POST['concern'] ?? '') . "\n" . (string) ($_POST['message'] ?? ''));
aks_capture_lead('lp-' . basename(__DIR__), $leadPost, $page);
file_put_contents('leads_log.txt', date('Y-m-d H:i:s') . " | $name | $mobile | $email | $concern | $message | $page | RECEIVED\n", FILE_APPEND | LOCK_EX);

// Spam: stored with status "spam" (CMS -> Leads), no e-mail and no CRM
if ($aksSpam !== '') {
    aks_spam_log('lp-' . basename(__DIR__), $aksSpam, $_POST);
    file_put_contents('leads_log.txt', date('Y-m-d H:i:s') . " | $name | $mobile | SPAM: $aksSpam (no mail, no CRM)\n", FILE_APPEND | LOCK_EX);
    header('Location: thank-you.php');
    exit;
}

// CRM (AtomCRM) for this landing page, see crm.php. Sent after the redirect, never blocks the form.
if (is_file(__DIR__ . '/crm.php')) {
    try {
        require_once __DIR__ . '/crm.php';
        $crmPage = (string) ($_SERVER['HTTP_REFERER'] ?? '');
        if ($crmPage === '' || parse_url($crmPage, PHP_URL_HOST) !== ($_SERVER['HTTP_HOST'] ?? '')) {
            $crmPage = $page;
        }
        aks_lp_crm_queue($_POST, $crmPage);
    } catch (Throwable $e) {
        error_log('LP CRM: ' . $e->getMessage());
    }
}

$mail = new PHPMailer(true);

try {
    // SMTP + From: website account from public_html/cms/config.php ('smtp'), see public_html/inc/aks-smtp.php
    require_once dirname(__DIR__, 3) . '/public_html/inc/aks-smtp.php';
    aks_smtp_apply($mail, 'Landing Page Form');

    foreach (aks_mail_to(['clinicaks@gmail.com']) as $to) {
        $mail->addAddress($to);
    }

    $mail->isHTML(true);
    $mail->Subject = 'DHT Landing - New Form Submission';

    $mail->Body = "
        <h3>New Lead Received</h3>
        <p><strong>Name:</strong> {$name}</p>
        <p><strong>Email:</strong> {$email}</p>
        <p><strong>Mobile:</strong> {$mobile}</p>
        <p><strong>Concern:</strong> {$concern}</p>
        <p><strong>Message:</strong><br>{$message}</p>
        <p><strong>Page:</strong> *{$page}* </p>
    ";

    $mail->send();
    $status = 'MAIL SENT';
} catch (Exception $e) {
    $status = 'MAIL FAILED: ' . $mail->ErrorInfo;
}

$log = date('Y-m-d H:i:s') . " | $name | $mobile | $email | $concern | $message | $page | $status\n";
file_put_contents('leads_log.txt', $log, FILE_APPEND | LOCK_EX);

header('Location: thank-you.php');
exit;
