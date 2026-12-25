<?php
require_once __DIR__ . '/_init.php';

if (!empty($_SESSION['usuario'])) {
    redirecionar('painel.php');
}
$quantidadeUsuarios = (int)$pdo->query('SELECT COUNT(*) FROM usuarios')->fetchColumn();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrar | Portal de Transparência</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<main class="container container-form">
    <header class="topo">
        <div>
            <p class="marca">Portal de Transparência e Acompanhamento de Benefícios Sociais</p>
            <h1>Acesso ao sistema</h1>
            <p class="subtitulo">Entre com seu usuário e senha.</p>
        </div>
    </header>
    <?php mostrar_flash(); ?>
    <?php if ($quantidadeUsuarios === 0): ?>
        <div class="alerta alerta-info">
            Ainda não existe usuário cadastrado. O administrador inicial deve ser criado pelo procedimento descrito no arquivo LEIA-ME.
        </div>
    <?php endif; ?>
    <form action="autenticar.php" method="POST" class="formulario formulario-uma-coluna">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <div class="campo campo-largo">
            <label for="email">E-mail</label>
            <input id="email" name="email" type="email" maxlength="150" required autocomplete="username">
        </div>
        <div class="campo campo-largo">
            <label for="senha">Senha</label>
            <input id="senha" name="senha" type="password" required autocomplete="current-password">
        </div>
        <div class="acoes-form campo-largo">
            <button class="botao botao-principal" type="submit">Entrar</button>
        </div>
    </form>
</main>
</body>
</html>
