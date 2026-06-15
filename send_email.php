<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name    = htmlspecialchars($_POST['name']);
    $email   = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);

    $to = "kwairobot@gmail.com";
    $subject = "Pesan dari Website SCENTIS";

    $body = "
    Nama  : $name
    Email : $email

    Pesan:
    $message
    ";

    $headers = "From: $email\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8";

    if (mail($to, $subject, $body, $headers)) {
        header("Location: index2.php?status=success#contact");
        exit;
    } else {
        header("Location: index2.php?status=error#contact");
        exit;
    }
}
