<?php
session_start();
header("Content-Type: application/json");

// valida POST
if (!isset($_POST['codigo'])) {
    echo json_encode(["success" => false, "message" => "Código não enviado."]);
    exit;
}

$codigo_digitado = trim($_POST['codigo']);

// valida formato
if (!preg_match('/^\d{6}$/', $codigo_digitado)) {
    echo json_encode(["success" => false, "message" => "Código inválido."]);
    exit;
}

// valida sessão
if (
    !isset($_SESSION['codigo_verificacao'], $_SESSION['codigo_expira'],
            $_SESSION['email_usuario'], $_SESSION['senha_hash'], $_SESSION['nome_usuario'])
) {
    echo json_encode(["success" => false, "message" => "Sessão inválida."]);
    exit;
}

// expirado
if (time() > $_SESSION['codigo_expira']) {
    echo json_encode(["success" => false, "message" => "Código expirado."]);
    exit;
}

// confere código
if ($codigo_digitado !== $_SESSION['codigo_verificacao']) {
    echo json_encode(["success" => false, "message" => "Código incorreto."]);
    exit;
}

// 🔐 CONEXÃO COM BANCO
$conn = new mysqli("localhost", "root", "", "site_usuario");

if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Erro no banco."]);
    exit;
}

// insere usuário
$stmt = $conn->prepare(
    "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)"
);
$stmt->bind_param(
    "sss",
    $_SESSION['nome_usuario'],
    $_SESSION['email_usuario'],
    $_SESSION['senha_hash']
);

$stmt->execute();

// limpa sessão
session_unset();
session_destroy();

echo json_encode([
    "success" => true,
    "message" => "Conta criada com sucesso!"
]);
exit;

?>