<?php
$logFile = 'legacy_dispatch_log.txt';

echo "<h2>Email Dispatch Log</h2>";

if (file_exists($logFile)) {
    echo "<pre>";
    echo file_get_contents($logFile);
    echo "</pre>";
} else {
    echo "No log file found yet. No emails have been sent.";
}

// Also show sendmail configuration
echo "<h3>PHP Mail Configuration:</h3>";
echo "Sendmail Path: " . ini_get('sendmail_path') . "<br>";
echo "SMTP Server: " . ini_get('SMTP') . "<br>";
echo "SMTP Port: " . ini_get('smtp_port') . "<br>";
echo "Sendmail From: " . ini_get('sendmail_from') . "<br>";
?>