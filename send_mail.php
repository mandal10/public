<?php
// Dummy credentials
$to_email = "recipient@example.com";
$from_email = "sender@example.com";
$subject = "Test HTML Email from Core PHP";

// HTML message
$message = "
<html>
<head>
    <title>Test HTML Email</title>
</head>
<body>
    <h1>Hello!</h1>
    <p>This is a <strong>test HTML email</strong> sent using Core PHP.</p>
</body>
</html>
";

// Additional headers for HTML email
$headers = "From: $from_email" . "\r\n" .
           "Reply-To: $from_email" . "\r\n" .
           "Content-Type: text/html; charset=UTF-8" . "\r\n" .
           "X-Mailer: PHP/" . phpversion();

// Validate email addresses
if (!filter_var($to_email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid recipient email address.");
}

if (!filter_var($from_email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid sender email address.");
}

// Attempt to send the email
if (mail($to_email, $subject, $message, $headers)) {
    echo "HTML email successfully sent to $to_email.";
} else {
    echo "Failed to send HTML email.";
}
?>