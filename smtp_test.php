<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

// Include PHPMailer library files
require __DIR__ . '/PHPMailer/src/Exception.php';
require __DIR__ . '/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/PHPMailer/src/SMTP.php';

// Set display errors for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<html><head><title>SMTP Debugger</title></head><body style='font-family: monospace; padding: 20px; background-color: #111; color: #eee;'>";
echo "<h2>Humeen SMTP Diagnostic Test</h2>";
echo "<p style='color: #ff9900;'><strong>WARNING:</strong> Delete this file from your server after debugging to protect your credentials!</p>";

if (!isset($_GET['run'])) {
  echo "<a href='?run=1' style='display:inline-block; padding:10px 20px; background:#0056b3; color:#fff; text-decoration:none; border-radius:5px;'>Click Here to Run SMTP Test</a>";
  exit;
}

echo "<h3>Starting Connection Test...</h3>";
echo "<pre style='background: #222; padding: 15px; border: 1px solid #444; border-radius: 5px; overflow-x: auto;'>";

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

  // Enable SMTP debug output
  $mail->SMTPDebug = SMTP::DEBUG_SERVER;
  // Output debug info in a format suitable for web browser
  $mail->Debugoutput = 'echo';

  // Recipients
  $mail->setFrom('hey@humeen.com', 'Humeen SMTP Tester');
  $mail->addAddress('hey@humeen.com');

  // Content
  $mail->isHTML(false);
  $mail->Subject = 'Humeen SMTP Debug Test';
  $mail->Body    = 'This is a test email sent from the SMTP diagnostic script.';

  echo "Sending test email to hey@humeen.com...\n\n";
  $mail->send();
  echo "\nSUCCESS: The email has been sent successfully! Your SMTP credentials and settings are correct.";
} catch (Exception $e) {
  echo "\n\nFAILURE: Could not send the email.";
  echo "\nMailer Error: " . $mail->ErrorInfo;
}

echo "</pre>";
echo "<p><a href='?run=1' style='color:#00bc8c;'>Run Test Again</a> | <a href='contact.php' style='color:#375a7f;'>Back to Form Page</a></p>";
echo "</body></html>";
?>
