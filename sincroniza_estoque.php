<?php
// Conexão com dkmarmitas.site
$host = 'localhost';
$user = 'u272874360_marmitas';
$pass = 'GGstudio#2310';
$db   = 'u272874360_marmitas';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

// CHAVE DE SEGURANÇA
$chave = 'GGstudio#2310';

// Função para enviar requisição à API do ilhascanarias.store
function atualizarProduto($id_api, $active, $chave) {
    $postData = [
        'id_api' => $id_api,
        'chave'  => $chave,
        'active' => $active
    ];

    $ch = curl_init('https://ilhascanarias.store/api/atualiza_produto.php');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
    $response = curl_exec($ch);
    curl_close($ch);

    return $response;
}

// 1. Desativar produtos com estoque <= 0
$sqlDesativa = "SELECT id, sabor FROM marmitas WHERE quantidade <= 0";
$resDesativa = $conn->query($sqlDesativa);

while ($row = $resDesativa->fetch_assoc()) {
    $response = atualizarProduto($row['id'], 0, $chave);
    echo "🔻 Desativando ID {$row['id']} ({$row['sabor']}): $response\n";
}

// 2. Ativar produtos com estoque > 0
$sqlAtiva = "SELECT id, sabor FROM marmitas WHERE quantidade > 0";
$resAtiva = $conn->query($sqlAtiva);

while ($row = $resAtiva->fetch_assoc()) {
    $response = atualizarProduto($row['id'], 1, $chave);
    echo "🔺 Ativando ID {$row['id']} ({$row['sabor']}): $response\n";
}

$conn->close();
