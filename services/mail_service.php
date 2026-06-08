<?php
require __DIR__ . '/../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;

function sendOTP($email, $otp) {

    $mail = new PHPMailer(true);

    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'your_email@gmail.com';
    $mail->Password = 'your_app_password';
    $mail->Port = 587;

    $mail->setFrom('your_email@gmail.com', 'POS System');
    $mail->addAddress($email);

    $mail->Subject = 'OTP';
    $mail->Body = "OTP: $otp";

    return $mail->send();
}