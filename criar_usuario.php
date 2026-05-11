<?php
require_once './config/database.php';

$nome = 'Diego';
$email = 'dkmonstersuplementos@gmail.com';
$senha = password_hash('2468', PASSWORD_DEFAULT); // senha segura com hash

$stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
$stmt->execute([$nome, $email, $senha]);

echo "Usuário Diego criado com sucesso!";
