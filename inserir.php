<?php
// Configurações do banco
$host = "localhost";
$user = "fdelima";     // seu usuário MySQL
$passwd = "Flima---0978*"; // sua senha
$bd = "agenda";

// Conectar ao banco
$conn = new mysqli($host, $user, $passwd, $bd);

// Verificar conexão
if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

// Pegar os dados do formulário
$nome = $_POST['nome'];
$email = $_POST['email'];

// Preparar e executar INSERT
$sql = "INSERT INTO contatos (nome, email) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $nome, $email);

if ($stmt->execute()) {
    echo "Contato salvo com sucesso!";
} else {
    echo "Erro: " . $stmt->error;
}

// Fechar conexão
$stmt->close();
$conn->close();
?>