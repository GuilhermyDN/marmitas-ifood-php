<?php
ob_start(); // Inicia o buffer de saída — evita erros com header

require_once './src/auth.php';
require_once './config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['quantidade'])) {
    $stmt = $pdo->prepare("UPDATE marmitas SET quantidade = ? WHERE id = ?");
    $stmt->execute([$_POST['quantidade'], $_POST['id']]);

    // Redirecionamento seguro com fallback JS
    header("Location: index.php");
    echo "<script>window.location.href = 'index.php';</script>";
    exit;
}
