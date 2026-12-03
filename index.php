<?php
// Página principal - Sistema de informações do usuário
require_once 'config.php';

// Processa login
if (isset($_POST['login'])) {
    $nome = trim($_POST['nome'] ?? '');
    if ($nome !== '') {
        $_SESSION['usuario_nome'] = $nome;
        header('Location: index.php');
        exit;
    }
}

// Processa logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}

// Processa mudança de tema
if (isset($_POST['mudar_tema'])) {
    $tema = $_POST['tema'] ?? 'claro';
    definirTema($tema);
    header('Location: index.php');
    exit;
}

$usuario = obterNomeUsuario();
$tema = obterTema();
$logado = usuarioLogado();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini Sistema - Informações do Usuário</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: Arial, sans-serif; }
        body { padding: 20px; transition: background 0.3s, color 0.3s; }
        .claro { background: #f5f5f5; color: #333; }
        .escuro { background: #222; color: #eee; }
        .container { max-width: 600px; margin: 0 auto; }
        .card { background: var(--card-bg); border-radius: 8px; padding: 20px; margin-bottom: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .claro .card { --card-bg: #fff; }
        .escuro .card { --card-bg: #333; }
        h1 { margin-bottom: 20px; text-align: center; }
        h2 { margin-bottom: 15px; border-bottom: 1px solid #ddd; padding-bottom: 10px; }
        .escuro h2 { border-color: #555; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; }
        .escuro input, .escuro select { background: #444; border-color: #555; color: #eee; }
        button { padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        button:hover { background: #0056b3; }
        .btn-secondary { background: #6c757d; }
        .btn-secondary:hover { background: #545b62; }
        .nav { display: flex; gap: 10px; justify-content: center; margin-bottom: 20px; flex-wrap: wrap; }
        .nav a { padding: 10px 15px; background: #007bff; color: white; text-decoration: none; border-radius: 4px; }
        .nav a:hover { background: #0056b3; }
        .info { display: grid; gap: 10px; }
        .info-item { padding: 10px; background: var(--info-bg); border-radius: 4px; }
        .claro .info-item { --info-bg: #e9ecef; }
        .escuro .info-item { --info-bg: #444; }
        .label { font-weight: bold; color: #007bff; }
        .escuro .label { color: #4dabf7; }
    </style>
</head>
<body class="<?php echo $tema; ?>">
    <div class="container">
        <h1>Mini Sistema de Usuário</h1>

        <div class="nav">
            <a href="index.php">Início</a>
            <a href="perfil.php">Perfil</a>
            <a href="preferencias.php">Preferências</a>
        </div>

        <div class="card">
            <h2>Bem-vindo</h2>
            <?php if ($logado): ?>
                <p>Olá, <strong><?php echo htmlspecialchars($usuario); ?></strong>!</p>
                <p>Você está logado no sistema.</p>
                <a href="?logout=1" class="btn-secondary">Sair</a>
            <?php else: ?>
                <p>Por favor, faça login para acessar o sistema.</p>
                <form method="POST">
                    <div class="form-group">
                        <label for="nome">Seu nome:</label>
                        <input type="text" id="nome" name="nome" required placeholder="Digite seu nome">
                    </div>
                    <button type="submit" name="login">Entrar</button>
                </form>
            <?php endif; ?>
        </div>

        <div class="card">
            <h2>Informações da Sessão</h2>
            <div class="info">
                <div class="info-item">
                    <span class="label">Usuário: </span>
                    <span><?php echo htmlspecialchars($usuario); ?></span>
                </div>
                <div class="info-item">
                    <span class="label">Tema atual: </span>
                    <span><?php echo $tema === 'claro' ? 'Claro' : 'Escuro'; ?></span>
                </div>
                <div class="info-item">
                    <span class="label">Sessão ativa: </span>
                    <span><?php echo $logado ? 'Sim' : 'Não'; ?></span>
                </div>
                <div class="info-item">
                    <span class="label">ID da sessão: </span>
                    <span><?php echo session_id(); ?></span>
                </div>
            </div>
        </div>
    </div>
</body>
</html>