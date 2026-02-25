<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

// Sanitize inputs
$name    = trim(htmlspecialchars($_POST["name"] ?? ""));
$email   = trim(htmlspecialchars($_POST["email"] ?? ""));
$subject = trim(htmlspecialchars($_POST["subject"] ?? ""));
$message = trim(htmlspecialchars($_POST["message"] ?? ""));

// Basic validation
if (empty($name) || empty($email) || empty($subject) || empty($message)) {
    header("Location: index.html?status=error");
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: index.html?status=invalid-email");
    exit;
}

// Where the email will go
$to = "info@tshilinzanzani.org";   // 🔥 CHANGE THIS

// Email headers
$headers  = "MIME-Version: 1.0\r\n";
$headers .= "Content-type:text/plain;charset=UTF-8\r\n";
$headers .= "From: $name <$email>\r\n";
$headers .= "Reply-To: $email\r\n";

// Email body
$emailBody  = "New Contact Form Submission\n\n";
$emailBody .= "Name: $name\n";
$emailBody .= "Email: $email\n";
$emailBody .= "Subject: $subject\n\n";
$emailBody .= "Message:\n$message\n";

// Send email
if (mail($to, $subject, $emailBody, $headers)) {
    header("Location: index.html?status=success");
} else {
    header("Location: index.html?status=error");
}

exit;
?>