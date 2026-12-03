<?php
// Página de perfil do usuário
require_once 'config.php';

// Redireciona se não estiver logado
if (!usuarioLogado()) {
    header('Location: index.php');
    exit;
}

$usuario = obterNomeUsuario();
$tema = obterTema();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil - Mini Sistema</title>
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
        .nav { display: flex; gap: 10px; justify-content: center; margin-bottom: 20px; flex-wrap: wrap; }
        .nav a { padding: 10px 15px; background: #007bff; color: white; text-decoration: none; border-radius: 4px; }
        .nav a:hover { background: #0056b3; }
        .info { display: grid; gap: 10px; }
        .info-item { padding: 10px; background: var(--info-bg); border-radius: 4px; }
        .claro .info-item { --info-bg: #e9ecef; }
        .escuro .info-item { --info-bg: #444; }
        .label { font-weight: bold; color: #007bff; }
        .escuro .label { color: #4dabf7; }
        .btn { display: inline-block; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 4px; }
        .btn:hover { background: #0056b3; }
        .btn-secondary { background: #6c757d; }
        .btn-secondary:hover { background: #545b62; }
    </style>
</head>
<body class="<?php echo $tema; ?>">
    <div class="container">
        <h1>Perfil do Usuário</h1>

        <div class="nav">
            <a href="index.php">Início</a>
            <a href="perfil.php">Perfil</a>
            <a href="preferencias.php">Preferências</a>
        </div>

        <div class="card">
            <h2>Dados do Perfil</h2>
            <div class="info">
                <div class="info-item">
                    <span class="label">Nome: </span>
                    <span><?php echo htmlspecialchars($usuario); ?></span>
                </div>
                <div class="info-item">
                    <span class="label">Tema preferido: </span>
                    <span><?php echo $tema === 'claro' ? 'Claro' : 'Escuro'; ?></span>
                </div>
                <div class="info-item">
                    <span class="label">Status: </span>
                    <span style="color: #28a745;">Logado</span>
                </div>
                <div class="info-item">
                    <span class="label">ID da sessão: </span>
                    <span><?php echo session_id(); ?></span>
                </div>
            </div>
        </div>

        <div class="card">
            <h2>Ações</h2>
            <p>As informações acima são mantidas via <strong>sessão PHP</strong> (dados do usuário) e <strong>cookie</strong> (preferência de tema).</p>
            <a href="index.php?logout=1" class="btn btn-secondary">Fazer Logout</a>
            <a href="preferencias.php" class="btn" style="margin-left: 10px;">Alterar Preferências</a>
        </div>
    </div>
</body>
</html>