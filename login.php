<?php
session_start();

$host = "localhost";
$usuarioDB = "root";
$senhaDB   = "";
$banco     = "site_usuario";

$conn = new mysqli($host, $usuarioDB, $senhaDB, $banco);
if ($conn->connect_error) {
    die("Erro de conexão");
}

$email = $_POST['email'];
$senha = $_POST['senha'];

$sql = "SELECT * FROM usuarios WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($login_correto){
    echo json_encode(["status"=>"ok"]);
}else{echo json_encode(["status"=>"erro"]);
}

if ($result->num_rows === 1) {

    $usuario = $result->fetch_assoc();

    if (password_verify($senha, $usuario['senha'])) {

        $_SESSION['email'] = $usuario['email'];
        $_SESSION['nome']  = $usuario['nome'];

        header("Location: alugueis pagina inicial.html");
        exit;

    } else {
        // 🔴 senha errada
        header("Location: index2.html?erro=login");
        exit;
    }

} else {
    // 🔴 email não encontrado
    header("Location: index2.html?erro=login");
    exit;
}
