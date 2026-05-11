<?php
$host = 'localhost';
$dbname = 'u272874360_marmitas';
$user = 'u272874360_marmitas';
$pass = 'GGstudio#2310'; // coloque sua senha aqui, se tiver

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro na conexão com o banco de dados: " . $e->getMessage());
}
?>
