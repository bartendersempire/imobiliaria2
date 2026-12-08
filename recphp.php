<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
$codigo =isset($_POST['codigo']) ? $_POST['codigo'] : null;
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'kaique.bruno.2510@gmail.com';
    $mail->Password = 'azmo llts tkpb jfcr'; // 🔥 não é sua senha normal
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom('SEUEMAIL@gmail.com', 'Seu Site');
    $email = $_POST['email'] ?? '';
    $mail->addAddress($email);

    $mail->isHTML(true);
    $mail->Subject = 'Codigo de recuperacao';
    $mail->Body = "Seu código é: <b>$codigo</b>";

    $mail->send();
} catch (Exception $e) {
    echo "Erro ao enviar email: {$mail->ErrorInfo}";
}
?>