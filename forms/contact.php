<?php

$receiving_email_address = 'essmairia.kaled@gmail.com';

// Get form data
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$subject = $_POST['subject'] ?? '';
$message = $_POST['message'] ?? '';

// Construct the email headers
$headers = "From: $name <$email>\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/plain; charset=utf-8\r\n";

// Construct the message
$mailMessage = "From: $name\n";
$mailMessage .= "Email: $email\n";
$mailMessage .= "Message: $message\n";

// Send the email using SMTP
$smtpHost = 'iportfolio-essmairia-khled.atwebpages.com';
$smtpPort = 221;
$smtpUsername = '4446135_khaled';
$smtpPassword = 'Essmairia@5';

$smtpConnection = fsockopen($smtpHost, $smtpPort, $errno, $errstr, 30);

if (!$smtpConnection) {
    echo "SMTP connection failed: $errstr ($errno)";
} else {
    // Connection successful, proceed with sending email
    fputs($smtpConnection, "EHLO\r\n");
    fputs($smtpConnection, "AUTH LOGIN\r\n");
    fputs($smtpConnection, base64_encode($smtpUsername) . "\r\n");
    fputs($smtpConnection, base64_encode($smtpPassword) . "\r\n");
    fputs($smtpConnection, "MAIL FROM: $email\r\n");
    fputs($smtpConnection, "RCPT TO: $receiving_email_address\r\n");
    fputs($smtpConnection, "DATA\r\n");
    fputs($smtpConnection, "Subject: $subject\r\n");
    fputs($smtpConnection, $headers . "\r\n");
    fputs($smtpConnection, $mailMessage . "\r\n");
    fputs($smtpConnection, ".\r\n");

    $response = fgets($smtpConnection);
    fclose($smtpConnection);

    if (substr($response, 0, 3) !== '250') {
        echo "Error sending email: $response";
    } else {
        echo "Message sent successfully!";
    }
}
?>
