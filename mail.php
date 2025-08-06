<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $phone = $_POST['phone'];
    $message = $_POST['message'];

    // Email content
    $to = "lijojohn@wmimc.com"; 
    $email_body = "You have received a new message from $name ($email):
        \n\nDETAILS
        \nPhone:$phone,
        \nSubject:$subject,
        \nMessage:$message";
    $subject = "New message from $name";
    // Send email
    $headers = "From: $email\r\nReply-To: $email";
    $mail_sent = mail($to, $subject, $email_body, $headers);

    if ($mail_sent) {
        header("Location: contact.php?status=success");
        exit();
    } else {
        header("Location: contact.php?status=error");
        exit();
    }
    
} else {
    echo "Method not allowed.";
}
?>