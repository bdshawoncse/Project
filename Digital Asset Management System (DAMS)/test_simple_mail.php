<?php
$to = "amitkarmokar55886@gmail.com";
$subject = "SIMPLE TEST - DAIS System";
$message = "If you receive this, your PHP mail is working!";
$headers = "From: amitkarmokar55886@gmail.com";

if(mail($to, $subject, $message, $headers)) {
    echo "✅ Email function executed. Check your Gmail SPAM folder!";
} else {
    echo "❌ Mail function returned FALSE. Email NOT sent.";
}

echo "<br><br>Sendmail path: " . ini_get('sendmail_path');
?>