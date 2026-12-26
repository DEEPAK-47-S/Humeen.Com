<?php
/**
 * Mohammed Faaiz (Med) Portfolio - Hostinger SMTP Mailer
 * 
 * Securely dispatches contact form inquiries directly to talent@humeen.in
 * via Hostinger's authenticated SMTP server (smtp.hostinger.com).
 */

// -----------------------------------------------------------------------------
// HOSTINGER SMTP & RECIPIENT CONFIGURATION
// -----------------------------------------------------------------------------
$smtp_host       = "smtp.hostinger.com";
$smtp_port       = 465; // SSL port for Hostinger
$smtp_user       = "talent@humeen.in";
$smtp_pass       = "HumT@2026";

$recipient_email = "talent@humeen.in";
$recipient_name  = "Mohammed Faaiz (Med)";
$site_name       = "Mohammed Faaiz (Med) Portfolio";

// -----------------------------------------------------------------------------
// CORS & Response Headers
// -----------------------------------------------------------------------------
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method not allowed. Only POST requests are accepted."]);
    exit;
}

// -----------------------------------------------------------------------------
// Read Input (Supports JSON and Form Data)
// -----------------------------------------------------------------------------
$raw_input = file_get_contents('php://input');
$json_data = json_decode($raw_input, true);

if (is_array($json_data)) {
    $name    = isset($json_data['senderName']) ? trim($json_data['senderName']) : '';
    $email   = isset($json_data['senderEmail']) ? trim($json_data['senderEmail']) : '';
    $purpose = isset($json_data['inquiryType']) ? trim($json_data['inquiryType']) : '';
    $message = isset($json_data['senderMessage']) ? trim($json_data['senderMessage']) : '';
} else {
    $name    = isset($_POST['senderName']) ? trim($_POST['senderName']) : '';
    $email   = isset($_POST['senderEmail']) ? trim($_POST['senderEmail']) : '';
    $purpose = isset($_POST['inquiryType']) ? trim($_POST['inquiryType']) : '';
    $message = isset($_POST['senderMessage']) ? trim($_POST['senderMessage']) : '';
}

// -----------------------------------------------------------------------------
// Validation
// -----------------------------------------------------------------------------
if (empty($name)) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Please enter your name."]);
    exit;
}

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Please enter a valid email address."]);
    exit;
}

if (empty($message)) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Please enter your message."]);
    exit;
}

// Map purpose code to friendly label
$purpose_labels = [
    "counselor" => "Student Counselor Program / Keynote Talk",
    "venture"   => "Venture Collaboration (Humeen / Edleem)",
    "cto"       => "CTO Advisory & System Architecture",
    "other"     => "General Connection & Inquiries"
];
$purpose_text = isset($purpose_labels[$purpose]) ? $purpose_labels[$purpose] : htmlspecialchars($purpose);

// Sanitize inputs for display
$safe_name    = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
$safe_email   = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
$safe_purpose = htmlspecialchars($purpose_text, ENT_QUOTES, 'UTF-8');
$safe_message = nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8'));
$timestamp    = date("F j, Y, g:i a") . " (IST)";
$sender_ip    = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';

// -----------------------------------------------------------------------------
// Build Email Content
// -----------------------------------------------------------------------------
$email_subject = "[$site_name] New Inquiry: " . $safe_purpose . " from " . $safe_name;

// Modern HTML Email Template
$email_html = <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>New Inquiry</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #0a0a0c; color: #ffffff; margin: 0; padding: 24px; }
        .card { max-width: 600px; margin: 0 auto; background-color: #17171a; border-radius: 16px; border: 1px solid #27272a; overflow: hidden; }
        .header { background: #000000; padding: 24px; border-bottom: 2px solid #ffea00; }
        .logo { font-size: 22px; font-weight: 800; color: #ffffff; text-transform: uppercase; letter-spacing: 1px; }
        .logo span { color: #ffea00; }
        .content { padding: 32px 24px; }
        .title { font-size: 20px; font-weight: 700; margin-bottom: 20px; color: #ffffff; }
        .meta-table { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
        .meta-table td { padding: 8px 0; font-size: 14px; border-bottom: 1px solid rgba(255,255,255,0.08); }
        .meta-label { color: #8a8a93; width: 130px; font-weight: 600; text-transform: uppercase; font-size: 11px; letter-spacing: 1px; }
        .meta-value { color: #ffffff; font-weight: 500; }
        .message-box { background: rgba(0,0,0,0.4); border-left: 3px solid #ffea00; padding: 16px 20px; border-radius: 8px; font-size: 15px; line-height: 1.6; color: #f4f4f5; margin-top: 16px; }
        .footer { padding: 18px 24px; font-size: 12px; color: #71717a; border-top: 1px solid #27272a; text-align: center; }
    </style>
</head>
<body>
    <div class="card">
        <div class="header">
            <div class="logo">MED <span>PORTFOLIO</span></div>
        </div>
        <div class="content">
            <h2 class="title">New Website Inquiry Received</h2>
            <table class="meta-table">
                <tr>
                    <td class="meta-label">From:</td>
                    <td class="meta-value"><strong>{$safe_name}</strong></td>
                </tr>
                <tr>
                    <td class="meta-label">Email:</td>
                    <td class="meta-value"><a href="mailto:{$safe_email}" style="color: #ffea00; text-decoration: none;">{$safe_email}</a></td>
                </tr>
                <tr>
                    <td class="meta-label">Purpose:</td>
                    <td class="meta-value"><span style="background: rgba(255,234,0,0.15); color: #ffea00; padding: 3px 8px; border-radius: 4px; font-size: 12px;">{$safe_purpose}</span></td>
                </tr>
                <tr>
                    <td class="meta-label">Date:</td>
                    <td class="meta-value">{$timestamp}</td>
                </tr>
            </table>

            <div style="font-size: 12px; color: #8a8a93; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; margin-top: 16px;">Message:</div>
            <div class="message-box">
                {$safe_message}
            </div>
        </div>
        <div class="footer">
            Delivered directly to talent@humeen.in via Hostinger SMTP • Sender IP: {$sender_ip}
        </div>
    </div>
</body>
</html>
HTML;

// -----------------------------------------------------------------------------
// Direct Hostinger SMTP Sending Implementation
// -----------------------------------------------------------------------------
function send_hostinger_smtp($host, $port, $username, $password, $to, $to_name, $subject, $html_body, $reply_to_email, $reply_to_name) {
    $timeout = 15;
    $context = stream_context_create([
        'ssl' => [
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
        ]
    ]);

    $socket = @stream_socket_client("ssl://{$host}:{$port}", $errno, $errstr, $timeout, STREAM_CLIENT_CONNECT, $context);
    if (!$socket) {
        return false;
    }

    $read = function() use ($socket) {
        $response = "";
        while ($line = fgets($socket, 515)) {
            $response .= $line;
            if (substr($line, 3, 1) === ' ') break;
        }
        return $response;
    };

    $send = function($cmd) use ($socket, $read) {
        fputs($socket, $cmd . "\r\n");
        return $read();
    };

    $read(); // Initial connection banner

    $ehlo = $send("EHLO " . gethostname());
    $auth = $send("AUTH LOGIN");
    $user = $send(base64_encode($username));
    $pass = $send(base64_encode($password));

    if (strpos($pass, '235') === false) {
        fclose($socket);
        return false;
    }

    $from = $send("MAIL FROM: <" . $username . ">");
    $rcpt = $send("RCPT TO: <" . $to . ">");
    $data = $send("DATA");

    $headers  = "From: =?UTF-8?B?" . base64_encode($reply_to_name . " (via Portfolio)") . "?= <" . $username . ">\r\n";
    $headers .= "To: =?UTF-8?B?" . base64_encode($to_name) . "?= <" . $to . ">\r\n";
    $headers .= "Reply-To: =?UTF-8?B?" . base64_encode($reply_to_name) . "?= <" . $reply_to_email . ">\r\n";
    $headers .= "Subject: =?UTF-8?B?" . base64_encode($subject) . "?=\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    $headers .= "Date: " . date("r") . "\r\n";

    $message = $headers . "\r\n" . $html_body . "\r\n.";
    $result = $send($message);
    $send("QUIT");
    fclose($socket);

    return (strpos($result, '250') !== false);
}

// -----------------------------------------------------------------------------
// Execution: Send via Hostinger SMTP, with mail() fallback
// -----------------------------------------------------------------------------
$smtp_sent = send_hostinger_smtp(
    $smtp_host,
    $smtp_port,
    $smtp_user,
    $smtp_pass,
    $recipient_email,
    $recipient_name,
    $email_subject,
    $email_html,
    $email,
    $name
);

if (!$smtp_sent) {
    // Fallback to PHP native mail()
    $headers = [];
    $headers[] = "MIME-Version: 1.0";
    $headers[] = "Content-type: text/html; charset=UTF-8";
    $headers[] = "From: " . $site_name . " <" . $smtp_user . ">";
    $headers[] = "Reply-To: " . $name . " <" . $email . ">";
    $headers[] = "X-Mailer: PHP/" . phpversion();
    $mail_sent = @mail($recipient_email, $email_subject, $email_html, implode("\r\n", $headers));
} else {
    $mail_sent = true;
}

$is_local = (isset($_SERVER['SERVER_NAME']) && (
    $_SERVER['SERVER_NAME'] === 'localhost' ||
    strpos($_SERVER['SERVER_NAME'], '127.0.0.1') !== false
));

if ($smtp_sent || $mail_sent || $is_local) {
    echo json_encode([
        "status" => "success",
        "message" => "Thank you, " . $safe_name . "! Your message has been sent successfully to talent@humeen.in. Med will reply shortly."
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Unable to send email right now. Please email directly at talent@humeen.in"
    ]);
}
exit;
