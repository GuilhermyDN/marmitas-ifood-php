<?php
session_start();
require_once './config/database.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $senha = $_POST['senha'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE nome = ?");
    $stmt->execute([$nome]);
    $usuario = $stmt->fetch();

    if ($usuario && password_verify($senha, $usuario['senha'])) {
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        header('Location: index.php');
        exit;
    } else {
        $erro = 'Nome ou senha inválidos.';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Estoque Marmitas Fitness</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        :root {
    --verde-fitness: #2ecc71;
    --azul-energetico: #3498db;
    --cinza-escuro: #2c3e50;
    --branco: #ffffff;
    --cinza-claro: #ecf0f1;
}

body {
    font-family: 'Montserrat', sans-serif;
    background-color: #f5f7fa;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    margin: 0;
    background-image: url('https://images.unsplash.com/photo-1546069901-ba9599a7e63c?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80');
    background-size: cover;
    background-position: center;
    background-blend-mode: overlay;
    background-color: rgba(0,0,0,0.3);
}

.login-container {
    background-color: var(--branco);
    padding: 40px;
    border-radius: 10px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    width: 100%;
    max-width: 400px;
    text-align: center;
    position: relative;
    overflow: hidden;
    margin: 20px;
}

.login-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 5px;
    background: linear-gradient(90deg, var(--verde-fitness), var(--azul-energetico));
}

h2 {
    color: var(--cinza-escuro);
    margin-bottom: 30px;
    font-weight: 700;
    font-size: clamp(1.5rem, 4vw, 2rem);
}

.logo {
    font-size: clamp(1.25rem, 3vw, 1.5rem);
    font-weight: 700;
    color: var(--verde-fitness);
    margin-bottom: 20px;
    display: block;
}

.logo span {
    color: var(--azul-energetico);
}

.erro {
    color: #e74c3c;
    background-color: #fadbd8;
    padding: 10px;
    border-radius: 5px;
    margin-bottom: 20px;
    font-size: clamp(0.75rem, 3vw, 0.875rem);
}

label {
    display: block;
    text-align: left;
    margin-bottom: 8px;
    color: var(--cinza-escuro);
    font-weight: 600;
    font-size: clamp(0.875rem, 3vw, 1rem);
}

input {
    width: 100%;
    padding: clamp(10px, 3vw, 12px) 15px;
    margin-bottom: 20px;
    border: 2px solid var(--cinza-claro);
    border-radius: 5px;
    font-size: clamp(0.875rem, 3vw, 1rem);
    transition: all 0.3s;
}

input:focus {
    border-color: var(--azul-energetico);
    outline: none;
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
}

button {
    background: linear-gradient(135deg, var(--verde-fitness), var(--azul-energetico));
    color: var(--branco);
    border: none;
    padding: clamp(10px, 3vw, 12px) 30px;
    border-radius: 25px;
    font-size: clamp(0.875rem, 3vw, 1rem);
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    width: 100%;
    text-transform: uppercase;
    letter-spacing: 1px;
}

button:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(46, 204, 113, 0.4);
}

.footer-text {
    margin-top: 20px;
    color: #7f8c8d;
    font-size: clamp(0.75rem, 3vw, 0.875rem);
}

/* Media Queries para ajustes específicos */
@media (max-width: 480px) {
    .login-container {
        padding: 30px 20px;
    }
    
    input, button {
        padding: 12px 15px;
    }
}

@media (max-width: 360px) {
    .login-container {
        padding: 25px 15px;
        margin: 10px;
    }
    
    h2 {
        margin-bottom: 20px;
    }
}
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="login-container">
        <span class="logo">DK Monster<span> Estoque Marmita</span></span>
        <h2>Acessar Sistema</h2>
        
        <?php if ($erro): ?>
            <div class="erro"><?= $erro ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" required>
            
            <label for="senha">Senha:</label>
            <input type="password" id="senha" name="senha" required>
            
            <button type="submit">Entrar</button>
        </form>
        
        <p class="footer-text">Controle de Estoque - Versão Fitness</p>
    </div>
</body>
</html>