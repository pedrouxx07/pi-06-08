<?php
$host = 'localhost';
$db = 'aqualimpa';  
$user = 'root';
$pass = '123456';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $nome = $_POST['nome'];
    $data_nascimento = $_POST['data_nascimento'];
    $email = $_POST['email'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO clientes (nome, data_nascimento, email, senha) VALUES (?, ?, ?, ?)");
    $stmt->execute([$nome, $data_nascimento, $email, $senha]);

   header("location: index.html");
   exit;

} catch (PDOException $e) {
    echo "Erro: " . $e->getMessage();
}
?>
