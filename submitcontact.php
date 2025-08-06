<?php
// Recipient
$to_email = "lijo.nubicus@gmail.com"; 

// Sender
$from_email = "info@wmimc.com"; 
$from_name = "WMIMC"; 

// Email subject and message
$subject = "Subject of your email";
$message = "This is the message body of your email.";

// Email headers
$headers = "From: $from_name <$from_email>\r\n";
$headers .= "Reply-To: $from_email\r\n";
$headers .= "Content-type: text/plain; charset=UTF-8\r\n";

// Gmail SMTP configuration
$smtp_username = "info@wmimc.com"; 
$smtp_password = "Online@4321";
$smtp_host = "mail.wmimc.com";
$smtp_port = 465; // TCP port to connect to
$smtp_secure = "tls"; // Enable TLS encryption

// PHP mail function to send email via Gmail SMTP
if (function_exists('mail')) {
    ini_set("SMTP", $smtp_host);
    ini_set("smtp_port", $smtp_port);
    ini_set("username", $smtp_username);
    ini_set("password", $smtp_password);
    ini_set("sendmail_from", $from_email);

    $success = mail($to_email, $subject, $message, $headers);

    if ($success) {
        echo "Email sent successfully!";
    } else {
        echo "Failed to send email.";
    }
} else {
    echo "PHP mail function is not available.";
}
?>