<?php
require_once './src/auth.php';
require_once './config/database.php';

// Atualização de quantidade (quando o formulário de edição é salvo)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['quantidade'])) {
    $id = (int) $_POST['id'];
    $novaQuantidade = (int) $_POST['quantidade'];

    // 1. Obter quantidade anterior
    $stmt = $pdo->prepare("SELECT quantidade FROM marmitas WHERE id = ?");
    $stmt->execute([$id]);
    $marmita = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($marmita) {
        $quantidadeAnterior = (int) $marmita['quantidade'];

        // 2. Atualizar a quantidade
        $stmt = $pdo->prepare("UPDATE marmitas SET quantidade = ? WHERE id = ?");
        $stmt->execute([$novaQuantidade, $id]);

        // 3. Registrar no log
        $usuarioId = $_SESSION['usuario_id'] ?? null;
        $stmt = $pdo->prepare("INSERT INTO logs_estoque (usuario_id, marmita_id, quantidade_antes, quantidade_depois) VALUES (?, ?, ?, ?)");
        $stmt->execute([$usuarioId, $id, $quantidadeAnterior, $novaQuantidade]);
    }

    // Redireciona para a âncora do item editado
    header("Location: index.php#marmita-" . $id);
    exit;
}

$editarId = isset($_GET['editar']) ? (int)$_GET['editar'] : null;

// Busca inicial de TODAS as marmitas. A filtragem é feita pelo JavaScript.
$stmt = $pdo->query("SELECT * FROM marmitas ORDER BY sabor ASC");
$marmitas = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estoque de Marmitas</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./assets/css/styles.css">
    <link rel="stylesheet" href="./assets/css/style.css">
</head>
<body>

    <div class="container">
        <div class="header">
            <h3>Estoque Atual</h3>
            <div class="header-links">
                <a href="reposicao.php" target="_blank">Reposição Rápida</a>
                <a href="logout.php">Sair</a>
            </div>
        </div>
        
        <div class="form-busca">
        </div>
        
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Sabor</th>
                        <th>Quantidade</th>
                        <th>Ação</th>
                    </tr>
                </thead>
                <tbody id="listaMarmitas">
                    <?php foreach ($marmitas as $marmita): ?>
                        <tr id="marmita-<?= $marmita['id'] ?>" class="<?= $marmita['quantidade'] < 8 ? 'baixo-estoque' : '' ?>">
                            
                            <?php if ($editarId === (int)$marmita['id']): ?>
                                <form method="POST" action="index.php">
                                    <td><?= $marmita['id'] ?></td>
                                    <td><?= htmlspecialchars($marmita['sabor']) ?></td>
                                    <td>
                                        <div class="qtd-controle">
                                            <button type="button" onclick="diminuir(<?= $marmita['id'] ?>)">−</button>
                                            <input type="number" name="quantidade" id="quantidade_<?= $marmita['id'] ?>" value="<?= $marmita['quantidade'] ?>" min="0">
                                            <button type="button" onclick="aumentar(<?= $marmita['id'] ?>)">+</button>
                                        </div>
                                    </td>
                                    <td>
                                        <input type="hidden" name="id" value="<?= $marmita['id'] ?>">
                                        <button type="submit">Salvar</button>
                                    </td>
                                </form>
                            <?php else: ?>
                                <td><?= $marmita['id'] ?></td>
                                <td><?= htmlspecialchars($marmita['sabor']) ?></td>
                                <td><?= $marmita['quantidade'] ?></td>
                                <td><a href="?editar=<?= $marmita['id'] ?>#marmita-<?= $marmita['id'] ?>">Editar</a></td>
                            <?php endif; ?>
                            
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // Funções de controle de quantidade
        function aumentar(id) {
            let input = document.getElementById('quantidade_' + id);
            input.value = parseInt(input.value) + 1;
        }

        function diminuir(id) {
            let input = document.getElementById('quantidade_' + id);
            let valor = parseInt(input.value);
            if (valor > 0) input.value = valor - 1;
        }

        // Script da busca em tempo real
        }, 300);
                });
            }
        });
    </script>
</body>
</html>