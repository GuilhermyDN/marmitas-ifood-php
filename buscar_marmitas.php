<?php
// buscar_marmitas.php

require_once './config/database.php';

// Pega o termo da busca enviado pelo JavaScript
$busca = $_GET['busca'] ?? '';

// Prepara a consulta SQL base
$sql = "SELECT * FROM marmitas";
$params = [];

// Se houver um termo de busca, adiciona o filtro WHERE
if (!empty($busca)) {
    $sql .= " WHERE sabor LIKE ?";
    $params[] = '%' . $busca . '%';
}

$sql .= " ORDER BY sabor ASC";

// Executa a consulta
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$marmitas = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Gera e retorna o HTML das linhas da tabela
if (count($marmitas) > 0) {
    foreach ($marmitas as $marmita) {
        // A classe e o link de editar/salvar não são necessários aqui,
        // pois a edição ainda exige um recarregamento da página.
        // Focamos em apenas exibir os dados da busca.
        echo "<tr class='" . ($marmita['quantidade'] < 8 ? 'baixo-estoque' : '') . "'>";
        echo "<td>" . $marmita['id'] . "</td>";
        echo "<td>" . htmlspecialchars($marmita['sabor']) . "</td>";
        echo "<td>" . $marmita['quantidade'] . "</td>";
        echo "<td><a href='?editar=" . $marmita['id'] . "#marmita-" . $marmita['id'] . "'>Editar</a></td>";
        echo "</tr>";
    }
} else {
    // Mensagem caso nenhum resultado seja encontrado
    echo "<tr><td colspan='4'>Nenhuma marmita encontrada.</td></tr>";
}