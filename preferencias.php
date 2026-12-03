<?php
// Página de preferências do usuário
require_once 'config.php';

// Redireciona se não estiver logado
if (!usuarioLogado()) {
    header('Location: index.php');
    exit;
}

// Processa mudança de tema
if (isset($_POST['mudar_tema'])) {
    $tema = $_POST['tema'] ?? 'claro';
    definirTema($tema);
    header('Location: preferencias.php');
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
    <title>Preferências - Mini Sistema</title>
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
        .radio-group { display: flex; gap: 20px; flex-wrap: wrap; }
        .radio-item { display: flex; align-items: center; gap: 8px; cursor: pointer; }
        .radio-item input { width: auto; }
        .nav { display: flex; gap: 10px; justify-content: center; margin-bottom: 20px; flex-wrap: wrap; }
        .nav a { padding: 10px 15px; background: #007bff; color: white; text-decoration: none; border-radius: 4px; }
        .nav a:hover { background: #0056b3; }
        button { padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        button:hover { background: #0056b3; }
        .btn-secondary { background: #6c757d; }
        .btn-secondary:hover { background: #545b62; }
        .info { display: grid; gap: 10px; }
        .info-item { padding: 10px; background: var(--info-bg); border-radius: 4px; }
        .claro .info-item { --info-bg: #e9ecef; }
        .escuro .info-item { --info-bg: #444; }
        .label { font-weight: bold; color: #007bff; }
        .escuro .label { color: #4dabf7; }
        .explicacao { font-size: 14px; color: #666; margin-top: 10px; }
        .escuro .explicacao { color: #aaa; }
    </style>
</head>
<body class="<?php echo $tema; ?>">
    <div class="container">
        <h1>Preferências do Usuário</h1>

        <div class="nav">
            <a href="index.php">Início</a>
            <a href="perfil.php">Perfil</a>
            <a href="preferencias.php">Preferências</a>
        </div>

        <div class="card">
            <h2>Tema do Sistema</h2>
            <p>Escolha seu tema preferido. A preferência é salva em <strong>cookie</strong> e persiste por 30 dias.</p>
            <form method="POST">
                <div class="form-group">
                    <label>Selecione o tema:</label>
                    <div class="radio-group">
                        <div class="radio-item">
                            <input type="radio" id="tema_claro" name="tema" value="claro" <?php echo $tema === 'claro' ? 'checked' : ''; ?>>
                            <label for="tema_claro">☀️ Claro</label>
                        </div>
                        <div class="radio-item">
                            <input type="radio" id="tema_escuro" name="tema" value="escuro" <?php echo $tema === 'escuro' ? 'checked' : ''; ?>>
                            <label for="tema_escuro">🌙 Escuro</label>
                        </div>
                    </div>
                </div>
                <button type="submit" name="mudar_tema">Salvar Preferência</button>
            </form>
        </div>

        <div class="card">
            <h2>Informações Atuais</h2>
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
                    <span class="label">Cookie tema: </span>
                    <span><?php echo isset($_COOKIE['tema_preferido']) ? 'Definido (' . htmlspecialchars($_COOKIE['tema_preferido']) . ')' : 'Não definido'; ?></span>
                </div>
            </div>
            <p class="explicacao">
                <strong>Sessão (PHP):</strong> Mantém o nome do usuário logado enquanto o navegador estiver aberto.<br>
                <strong>Cookie:</strong> Mantém a preferência de tema por 30 dias, mesmo fechando o navegador.
            </p>
        </div>

        <div class="card">
            <a href="index.php?logout=1" class="btn btn-secondary">Fazer Logout</a>
            <a href="perfil.php" class="btn" style="margin-left: 10px;">Ver Perfil</a>
        </div>
    </div>
</body>
</html>