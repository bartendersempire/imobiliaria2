<?php
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

// DADOS DO FORMULÁRIO DE CADASTRO
$email = $_POST['email'] ?? null;
$nome  = $_POST['nome'] ?? null;
$senha = $_POST['senha'] ?? null;

if (!$email || !$senha || !$nome) {
    die("Dados inválidos.");
}

// gera código
$codigo = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);


// salva TUDO na sessão
$_SESSION['codigo_verificacao'] = $codigo;
$_SESSION['codigo_expira'] = time() + 300;
$_SESSION['email_usuario'] = $email;
$_SESSION['nome_usuario']  = $nome;
$_SESSION['senha_hash']    = password_hash($senha, PASSWORD_DEFAULT);
$sql = "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)";
// envia email
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'kaique.bruno.2510@gmail.com';
    $mail->Password = 'azmo llts tkpb jfcr';
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom('SEU_EMAIL@gmail.com', 'Click Espacos');
    $mail->addAddress($email);

    $mail->isHTML(true);
    $mail->Subject = 'Confirmacao de Cadastro';
    $mail->Body = "
        <h3>Ola, $nome!</h3>
        <p>Seu codigo de confirmacao e:</p>
        <h2>$codigo</h2>
    ";

    $mail->send();
    header("Location: verif.html");
    exit;

} catch (Exception $e) {
    echo "Erro ao enviar email: " . $mail->ErrorInfo;
    exit;
}

?>
