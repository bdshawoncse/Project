<?php
$to = "amitkarmokar2003@gmail.com";
$subject = "VERIFICATION TEST - " . date('Y-m-d H:i:s');
$message = "This is a verification email from your DAIS system.
           
           Sent at: " . date('Y-m-d H:i:s') . "
           
           If you received this, your email system is WORKING!";
$headers = "From: amitkarmokar55886@gmail.com";

if(mail($to, $subject, $message, $headers)) {
    echo "✅ Email sent to: " . $to . "<br>";
    echo "Time: " . date('Y-m-d H:i:s') . "<br>";
    echo "<br>Check your Gmail Inbox and Spam folder!";
} else {
    echo "❌ Failed to send email.";
}
?>