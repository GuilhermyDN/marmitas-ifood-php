<?php
require_once './src/auth.php';
require_once './config/database.php';

$mensagem = '';

// Buscar sabores existentes
$stmt = $pdo->query("SELECT sabor FROM marmitas ORDER BY sabor ASC");
$sabores = $stmt->fetchAll(PDO::FETCH_COLUMN);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $saborSelecionado = $_POST['sabor_select'] ?? '';
    $saborOutro = trim($_POST['sabor_outro'] ?? '');
    $quantidade = (int)($_POST['quantidade'] ?? 0);

    // Define o sabor real
    $sabor = $saborSelecionado === 'outro' ? $saborOutro : $saborSelecionado;

    if ($sabor !== '' && $quantidade > 0) {
        $stmt = $pdo->prepare("SELECT * FROM marmitas WHERE sabor = ?");
        $stmt->execute([$sabor]);
        $existe = $stmt->fetch();

        if ($existe) {
            $novaQuantidade = $existe['quantidade'] + $quantidade;
            $stmt = $pdo->prepare("UPDATE marmitas SET quantidade = ? WHERE id = ?");
            $stmt->execute([$novaQuantidade, $existe['id']]);
            $mensagem = "Estoque atualizado com sucesso.";
        } else {
            $stmt = $pdo->prepare("INSERT INTO marmitas (sabor, quantidade) VALUES (?, ?)");
            $stmt->execute([$sabor, $quantidade]);
            $mensagem = "Nova marmita cadastrada com sucesso.";
        }
    } else {
        $mensagem = "Informe um sabor e uma quantidade válida.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Adicionar ao Estoque</title>
    <script>
        function toggleOutroSabor(select) {
            document.getElementById('outro_sabor').style.display =
                select.value === 'outro' ? 'block' : 'none';
        }
    </script>
</head>
<body>
    <h2>Adicionar Marmita ao Estoque</h2>
    <a href="index.php">← Voltar</a>

    <?php if ($mensagem): ?>
        <p><strong><?= $mensagem ?></strong></p>
    <?php endif; ?>

    <form method="POST">
        <label>Selecione o Sabor:</label><br>
        <select name="sabor_select" onchange="toggleOutroSabor(this)" required>
            <option value="">-- Escolha um sabor --</option>
            <?php foreach ($sabores as $s): ?>
                <option value="<?= htmlspecialchars($s) ?>"><?= htmlspecialchars($s) ?></option>
            <?php endforeach; ?>
            <option value="outro">Outro (Novo Sabor)</option>
        </select><br><br>

        <div id="outro_sabor" style="display:none;">
            <label>Novo sabor:</label><br>
            <input type="text" name="sabor_outro"><br><br>
        </div>

        <label>Quantidade a adicionar:</label><br>
        <input type="number" name="quantidade" min="1" required><br><br>

        <button type="submit">Salvar</button>
    </form>
</body>
</html>
