<?php
require_once './src/auth.php';
require_once './config/database.php';

// Número do WhatsApp (coloque com DDI e DDD, sem traços ou espaços)
$numeroWhatsapp = '5511987291102'; // Ex: 5599999999999

// Buscar marmitas com menos de 8 unidades
$stmt = $pdo->query("SELECT sabor, quantidade FROM marmitas WHERE quantidade < 8");
$marmitas = $stmt->fetchAll();

// Gerar mensagem
if (count($marmitas) === 0) {
    echo "Todas as marmitas estão com estoque OK!";
    exit;
}

$mensagem = "Reposição necessária para os seguintes sabores:\n\n";

foreach ($marmitas as $m) {
    $mensagem .= "- {$m['sabor']} ({$m['quantidade']} unidades)\n";
}

$mensagem .= "\nFavor repor o quanto antes. Obrigado!";
$mensagemCodificada = urlencode($mensagem);

$link = "https://wa.me/$numeroWhatsapp?text=$mensagemCodificada";

header("Location: $link");
exit;
