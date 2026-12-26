<?php
define('HUMEEN_APP', true);
require_once __DIR__ . '/config.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

// Include PHPMailer library files
require __DIR__ . '/PHPMailer/src/Exception.php';
require __DIR__ . '/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/PHPMailer/src/SMTP.php';

/**
 * Send server-side Lead conversion event to OpenAI Ads Conversions API
 *
 * @param string $eventId Unique event ID for deduplication
 * @param string $email User email
 * @param string $phone User phone
 * @param string|null $oppref OpenAI click referral token
 * @return bool
 */
function send_openai_lead_conversion($eventId, $email, $phone, $oppref = null) {
  if (!defined('OPENAI_CAPI_KEY') || empty(OPENAI_CAPI_KEY) || OPENAI_CAPI_KEY === 'YOUR_OPENAI_CAPI_KEY_HERE') {
    return false;
  }

  $pixelId = defined('OPENAI_PIXEL_ID') ? OPENAI_PIXEL_ID : '2bCHHXQJRr4YzTgDYmnENL';
  $url = "https://bzr.openai.com/v1/events?pid=" . urlencode($pixelId);

  // Normalize and hash user data using SHA-256 for enhanced matching and privacy
  $hashedEmail = !empty($email) ? hash('sha256', strtolower(trim($email))) : null;
  $cleanPhone = preg_replace('/[^0-9+]/', '', (string)$phone);
  $hashedPhone = !empty($cleanPhone) ? hash('sha256', $cleanPhone) : null;

  $userData = [
    'client_ip_address' => $_SERVER['REMOTE_ADDR'] ?? '',
    'client_user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? ''
  ];
  if ($hashedEmail) {
    $userData['em'] = [$hashedEmail];
  }
  if ($hashedPhone) {
    $userData['ph'] = [$hashedPhone];
  }

  $event = [
    'id' => $eventId,
    'event_id' => $eventId,
    'type' => 'lead_created',
    'event_name' => 'lead_created',
    'timestamp_ms' => round(microtime(true) * 1000),
    'event_time' => time(),
    'action_source' => 'website',
    'data' => [
      'type' => 'customer_action'
    ],
    'user_data' => $userData
  ];

  if (!empty($oppref)) {
    $event['oppref'] = $oppref;
  }

  $payload = json_encode([
    'events' => [$event]
  ]);

  $ch = curl_init($url);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
  curl_setopt($ch, CURLOPT_POST, true);
  curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
  curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Bearer ' . OPENAI_CAPI_KEY
  ]);
  curl_setopt($ch, CURLOPT_TIMEOUT, 4);
  curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 2);
  curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);

  $response = curl_exec($ch);
  $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
  curl_close($ch);

  return $httpCode >= 200 && $httpCode < 300;
}

// Set security headers
header('Content-Type: application/json');
header("X-XSS-Protection: 1; mode=block");
header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: SAMEORIGIN");
header("Referrer-Policy: strict-origin-when-cross-origin");

// Make sure it's a POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  echo json_encode(['status' => 'error', 'message' => 'Method not allowed.']);
  exit;
}

// Retrieve and sanitize form values
$honeypot = isset($_POST['website_url']) ? trim($_POST['website_url']) : '';
$oppref = isset($_POST['oppref']) && !empty($_POST['oppref'])
  ? trim($_POST['oppref'])
  : (isset($_COOKIE['__oppref']) ? trim($_COOKIE['__oppref']) : '');

// If honeypot is filled, it's a bot submission! Silent success discard.
if (!empty($honeypot)) {
  echo json_encode(['status' => 'success', 'message' => 'Thank you! Your inquiry has been sent successfully.']);
  exit;
}

$name = isset($_POST['name']) ? htmlspecialchars(strip_tags(trim($_POST['name'])), ENT_QUOTES, 'UTF-8') : '';
$email = isset($_POST['email']) ? filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL) : '';
$phone = isset($_POST['phone']) ? htmlspecialchars(strip_tags(trim($_POST['phone'])), ENT_QUOTES, 'UTF-8') : '';
$service = isset($_POST['service']) ? htmlspecialchars(strip_tags(trim($_POST['service'])), ENT_QUOTES, 'UTF-8') : '';
$budget = isset($_POST['budget']) ? htmlspecialchars(strip_tags(trim($_POST['budget'])), ENT_QUOTES, 'UTF-8') : '';
$timeline = isset($_POST['timeline']) ? htmlspecialchars(strip_tags(trim($_POST['timeline'])), ENT_QUOTES, 'UTF-8') : '';
$subject = isset($_POST['subject']) ? htmlspecialchars(strip_tags(trim($_POST['subject'])), ENT_QUOTES, 'UTF-8') : '';
$message = isset($_POST['message']) ? htmlspecialchars(strip_tags(trim($_POST['message'])), ENT_QUOTES, 'UTF-8') : '';

// Basic validations
if (empty($name) || empty($email) || empty($phone) || empty($service) || empty($budget) || empty($timeline) || empty($message)) {
  echo json_encode(['status' => 'error', 'message' => 'Please fill in all required fields.']);
  exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  echo json_encode(['status' => 'error', 'message' => 'Please enter a valid email address.']);
  exit;
}

// Set recipient email address
$to = 'hey@humeen.com';

// Construct the email subject
$email_subject = "New Contact: " . $subject;

// Build clean, professional HTML content
$email_content = "
<html>
<head>
  <title>New Humeen Contact Form Submission</title>
</head>
<body style=\"font-family: 'Outfit', 'Helvetica Neue', Helvetica, Arial, sans-serif; background-color: #0f1015; padding: 30px; color: #ffffff;\">
  <div style=\"max-width: 600px; margin: 0 auto; background-color: #12141a; border: 1px solid rgba(255,255,255,0.08); border-radius: 16px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.5);\">
    <div style=\"background-color: #0002d5; padding: 25px; text-align: center;\">
      <h2 style=\"margin: 0; color: #ffffff; font-size: 24px; font-weight: 700; letter-spacing: 0.5px; text-transform: uppercase;\">Message Received</h2>
    </div>
    <div style=\"padding: 35px;\">
      <p style=\"color: rgba(255,255,255,0.7); font-size: 16px; line-height: 1.6; margin-bottom: 25px;\">You have received a new submission from the contact form on your website.</p>
      
      <table style=\"width: 100%; border-collapse: collapse; margin-bottom: 25px;\">
        <tr>
          <td style=\"padding: 12px 0; border-bottom: 1px solid rgba(255,255,255,0.08); font-weight: 600; width: 35%; color: rgba(255,255,255,0.9); font-size: 15px;\">Sender Name:</td>
          <td style=\"padding: 12px 0; border-bottom: 1px solid rgba(255,255,255,0.08); color: rgba(255,255,255,0.7); font-size: 15px;\">" . htmlspecialchars($name) . "</td>
        </tr>
        <tr>
          <td style=\"padding: 12px 0; border-bottom: 1px solid rgba(255,255,255,0.08); font-weight: 600; color: rgba(255,255,255,0.9); font-size: 15px;\">Email Address:</td>
          <td style=\"padding: 12px 0; border-bottom: 1px solid rgba(255,255,255,0.08); color: rgba(255,255,255,0.7); font-size: 15px;\"><a href=\"mailto:" . htmlspecialchars($email) . "\" style=\"color: #0002d5; text-decoration: none;\">" . htmlspecialchars($email) . "</a></td>
        </tr>
        <tr>
          <td style=\"padding: 12px 0; border-bottom: 1px solid rgba(255,255,255,0.08); font-weight: 600; color: rgba(255,255,255,0.9); font-size: 15px;\">Phone Number:</td>
          <td style=\"padding: 12px 0; border-bottom: 1px solid rgba(255,255,255,0.08); color: rgba(255,255,255,0.7); font-size: 15px;\">" . htmlspecialchars($phone) . "</td>
        </tr>
        <tr>
          <td style=\"padding: 12px 0; border-bottom: 1px solid rgba(255,255,255,0.08); font-weight: 600; color: rgba(255,255,255,0.9); font-size: 15px;\">Service Needed:</td>
          <td style=\"padding: 12px 0; border-bottom: 1px solid rgba(255,255,255,0.08); color: rgba(255,255,255,0.7); font-size: 15px;\">" . htmlspecialchars($service) . "</td>
        </tr>
        <tr>
          <td style=\"padding: 12px 0; border-bottom: 1px solid rgba(255,255,255,0.08); font-weight: 600; color: rgba(255,255,255,0.9); font-size: 15px;\">Monthly Budget:</td>
          <td style=\"padding: 12px 0; border-bottom: 1px solid rgba(255,255,255,0.08); color: rgba(255,255,255,0.7); font-size: 15px;\">" . htmlspecialchars($budget) . "</td>
        </tr>
        <tr>
          <td style=\"padding: 12px 0; border-bottom: 1px solid rgba(255,255,255,0.08); font-weight: 600; color: rgba(255,255,255,0.9); font-size: 15px;\">Timeline / Launch:</td>
          <td style=\"padding: 12px 0; border-bottom: 1px solid rgba(255,255,255,0.08); color: rgba(255,255,255,0.7); font-size: 15px;\">" . htmlspecialchars($timeline) . "</td>
        </tr>
        <tr>
          <td style=\"padding: 12px 0; border-bottom: 1px solid rgba(255,255,255,0.08); font-weight: 600; color: rgba(255,255,255,0.9); font-size: 15px;\">Subject:</td>
          <td style=\"padding: 12px 0; border-bottom: 1px solid rgba(255,255,255,0.08); color: rgba(255,255,255,0.7); font-size: 15px;\">" . htmlspecialchars($subject) . "</td>
        </tr>
      </table>
      
      <div style=\"background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.08); border-left: 4px solid #0002d5; padding: 20px; border-radius: 8px;\">
        <h4 style=\"margin: 0 0 10px 0; font-size: 13px; font-weight: 600; text-transform: uppercase; color: rgba(255,255,255,0.5); letter-spacing: 0.5px;\">Message Details:</h4>
        <p style=\"margin: 0; color: rgba(255,255,255,0.85); font-size: 15px; line-height: 1.6; white-space: pre-wrap;\">" . nl2br(htmlspecialchars($message)) . "</p>
      </div>
    </div>
    <div style=\"background-color: #0f1015; padding: 15px 35px; text-align: center; font-size: 12px; color: rgba(255,255,255,0.4); border-top: 1px solid rgba(255,255,255,0.08);\">
      Sent from the Humeen Contact Form.
    </div>
  </div>
</body>
</html>
";

// Send email using PHPMailer
$mail = new PHPMailer(true);

try {
  // Server settings
  $mail->isSMTP();
  $mail->Host = 'smtp.hostinger.com';
  $mail->SMTPAuth = true;
  $mail->Username = 'hey@humeen.com';
  $mail->Password = 'Humee@@54321/';
  $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // SSL encryption
  $mail->Port = 465;

  // Recipients
  $mail->setFrom('hey@humeen.com', 'Humeen Website');
  $mail->addAddress('hey@humeen.com');
  $mail->addReplyTo($email, $name);

  // Content
  $mail->isHTML(true);
  $mail->CharSet = 'UTF-8';
  $mail->Subject = $email_subject;
  $mail->Body = $email_content;

  $mail->send();

  // Send automatic HTML confirmation email to the client
  if (!empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
    try {
      $clientMail = new PHPMailer(true);
      $clientMail->isSMTP();
      $clientMail->Host = 'smtp.hostinger.com';
      $clientMail->SMTPAuth = true;
      $clientMail->Username = 'hey@humeen.com';
      $clientMail->Password = 'Humee@@54321/';
      $clientMail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
      $clientMail->Port = 465;

      $clientMail->setFrom('hey@humeen.com', 'Humeen');
      $clientMail->addAddress($email, $name);
      $clientMail->addReplyTo('hey@humeen.com', 'Humeen');

      $clientMail->isHTML(true);
      $clientMail->CharSet = 'UTF-8';
      $clientMail->Subject = 'We received your request - Humeen';
      $clientMail->Body = '<!DOCTYPE html>
<html>
<body style="margin:0;padding:0;background:#0a0a0c;font-family:Arial,sans-serif;color:#ffffff;">
  <div style="max-width:600px;margin:30px auto;background:#111114;border:1px solid #1e3a8a;border-radius:16px;overflow:hidden;">
    <div style="background:linear-gradient(90deg,#0a0a0c 0%,#1d4ed8 50%,#0a0a0c 100%);padding:32px;text-align:center;">
      <h1 style="margin:0;color:#ffffff;font-size:24px;letter-spacing:1px;">HUMEEN</h1>
      <p style="margin:8px 0 0;color:#93c5fd;font-size:13px;">Creative Digital Agency &amp; Influencer Production</p>
    </div>
    <div style="padding:32px;">
      <h2 style="margin:0 0 12px;color:#ffffff;font-size:20px;">Hi ' . htmlspecialchars($name) . ',</h2>
      <p style="margin:0 0 20px;color:rgba(255,255,255,0.8);font-size:15px;line-height:1.6;">
        Thank you for reaching out to Humeen! We have received your inquiry and our team will get back to you within 24 hours.
      </p>
      <div style="background:rgba(255,255,255,0.03);border:1px solid rgba(56,189,248,0.25);border-radius:12px;padding:18px;margin-bottom:24px;">
        <p style="margin:0 0 8px;font-size:13px;color:#38bdf8;font-weight:bold;text-transform:uppercase;">Your Submitted Details</p>
        <p style="margin:4px 0;font-size:14px;color:rgba(255,255,255,0.85);"><strong>Phone:</strong> ' . htmlspecialchars($phone) . '</p>
        <p style="margin:4px 0;font-size:14px;color:rgba(255,255,255,0.85);"><strong>Service:</strong> ' . htmlspecialchars($service) . '</p>
        <p style="margin:4px 0;font-size:14px;color:rgba(255,255,255,0.85);"><strong>Budget:</strong> ' . htmlspecialchars($budget) . '</p>
        <p style="margin:4px 0;font-size:14px;color:rgba(255,255,255,0.85);"><strong>Timeline:</strong> ' . htmlspecialchars($timeline) . '</p>
      </div>
      <div style="text-align:center;">
        <a href="https://humeen.com" style="display:inline-block;padding:12px 26px;background:#2563eb;color:#ffffff;text-decoration:none;border-radius:999px;font-weight:bold;font-size:14px;margin:4px;">Visit Humeen.com</a>
        <a href="https://erp.humeen.com" style="display:inline-block;padding:12px 26px;background:#1f2937;border:1px solid #38bdf8;color:#ffffff;text-decoration:none;border-radius:999px;font-weight:bold;font-size:14px;margin:4px;">Visit Our ERP</a>
      </div>
    </div>
    <div style="background:#0a0a0c;padding:16px;text-align:center;font-size:12px;color:rgba(255,255,255,0.45);border-top:1px solid rgba(255,255,255,0.08);">
      &copy;2026 Humeen. All rights reserved.
    </div>
  </div>
</body>
</html>';
      $clientMail->send();
    } catch (\Exception $autoReplyEx) {
      // Non-blocking: do not fail main response if auto-reply fails
    }
  }

  // Generate a unique event ID for deduplication between Pixel and Conversions API
  $eventId = bin2hex(random_bytes(16));

  // Trigger server-side OpenAI Conversions API lead event
  try {
    send_openai_lead_conversion($eventId, $email, $phone, $oppref);
  } catch (\Exception $capiEx) {
    // Non-blocking: fail-safe ensures client response is never disrupted
  }

  echo json_encode([
    'status' => 'success',
    'message' => 'Thank you! Your message has been sent successfully.',
    'event_id' => $eventId
  ]);
} catch (Exception $e) {
  echo json_encode(['status' => 'error', 'message' => 'Oops! Something went wrong and we couldn\'t send your message. Error: ' . $mail->ErrorInfo]);
}
?>