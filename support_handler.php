<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = htmlspecialchars($_POST['username']);
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
    $subject = htmlspecialchars($_POST['subject']);
    $message = htmlspecialchars($_POST['message']);

    // Basic validation
    if (!$email || empty($username) || empty($subject) || empty($message)) {
        die("Please fill in all fields correctly.");
    }

    // Example: Save to database or send via email
    $to = "admin@virusx.cf";
    $headers = "From: $email\r\nContent-Type: text/plain; charset=UTF-8";
    $fullMessage = "Username: $username\nEmail: $email\n\n$message";

    mail($to, "Support Request: $subject", $fullMessage, $headers);

    echo "<script>alert('Your ticket has been sent!'); window.location.href='support.php';</script>";
}
?>