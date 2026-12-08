<?php
// Configurações do banco de dados
$host = "localhost";
$usuario = "root";
$senha_db = "";
$banco = "site_usuario";

// Conectar ao MySQL
$conn = new mysqli($host, $usuario, $senha_db, $banco);

// Verificar conexão
if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

// Verificar se veio via POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Acesso inválido");
}

// Pegar dados do formulário
$email = trim($_POST['email'] ?? '');
$senha = $_POST['senha'] ?? '';
$confirmar = $_POST['confisenha'] ?? '';
$nome  = trim($_POST['nome'] ?? '');

// Validação básica
if ($email === '' || $senha === '' || $nome === '' || $confirmar === '') {
    die("Preencha todos os campos");
}

// Validar senha
if ($senha !== $confirmar) {
    die("As senhas não coincidem");
}

// Gerar hash da senha
$senha_hash = password_hash($senha, PASSWORD_DEFAULT);

// Inserir no banco
$sql = "INSERT INTO usuarios (email, senha, nome) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $email, $senha_hash, $nome);

if ($stmt->execute()) {
    echo "<script>
        alert('Conta criada com sucesso!');
        window.location.href = 'verif.html';
    </script>";
} else {
    echo "Erro ao criar conta: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>