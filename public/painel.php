<?php
require_once __DIR__ . '/_auth.php';
exigir_login();
$usuario = usuario_atual();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel | Portal de Transparência</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<main class="container">
    <header class="topo">
        <div>
            <p class="marca">Portal de Transparência e Acompanhamento de Benefícios Sociais</p>
            <h1>Painel do sistema</h1>
            <p class="subtitulo">Bem-vindo(a), <?= e($usuario['nome']) ?>.</p>
        </div>
        <form action="logout.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <button class="botao botao-secundario" type="submit">Sair</button>
        </form>
    </header>
    <?php mostrar_flash(); ?>
    <section class="atalhos">
        <a class="atalho" href="listar_cidadaos.php"><strong>Gestão de cidadãos</strong><span>Cadastrar, consultar e atualizar cidadãos.</span></a>
        <?php if ($usuario['perfil'] === 'administrador'): ?>
            <a class="atalho" href="listar_usuarios.php"><strong>Gestão de usuários</strong><span>Criar e gerenciar acessos ao sistema.</span></a>
        <?php endif; ?>
    </section>
    <p class="nota">Perfil conectado: <strong><?= e(ucfirst($usuario['perfil'])) ?></strong>.</p>
</main>
</body>
</html>
