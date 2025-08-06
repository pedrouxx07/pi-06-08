<?php
session_start();

$host = 'localhost';
$db = 'aqualimpa';
$user = 'root';
$pass = '123456';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $usuario = $_POST['usuario'];
    $senha = $_POST['senha'];

    $stmt = $pdo->prepare("SELECT * FROM clientes WHERE email = ? OR nome = ?");
    $stmt->execute([$usuario, $usuario]);
    $cliente = $stmt->fetch();

    if ($cliente && password_verify($senha, $cliente['senha'])) {
        $_SESSION['cliente'] = $cliente['nome'];
       header("location: /index.html");
       exit;

    } else {
        echo "Usuário ou senha incorretos!";
    }
} catch (PDOException $e) {
    echo "Erro: " . $e->getMessage();
}
?>
