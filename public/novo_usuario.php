<?php
require_once __DIR__ . '/_auth.php';
exigir_admin();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Novo usuário</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body><main class="container container-form">
<header class="topo"><div><p class="marca">Portal de Transparência</p><h1>Novo usuário</h1><p class="subtitulo">Crie um acesso para administrador ou atendente.</p></div><a class="botao botao-secundario" href="listar_usuarios.php">Voltar</a></header>
<?php mostrar_flash(); ?>
<form action="salvar_usuario.php" method="POST" class="formulario">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<div class="campo campo-largo"><label for="nome">Nome completo *</label><input id="nome" name="nome" maxlength="150" required></div>
<div class="campo campo-largo"><label for="email">E-mail *</label><input id="email" name="email" type="email" maxlength="150" required></div>
<div class="campo"><label for="senha">Senha *</label><input id="senha" name="senha" type="password" minlength="8" required autocomplete="new-password"><small>Mínimo de 8 caracteres.</small></div>
<div class="campo"><label for="perfil">Perfil *</label><select id="perfil" name="perfil" required><option value="atendente">Atendente</option><option value="administrador">Administrador</option></select></div>
<div class="acoes-form campo-largo"><button class="botao botao-principal" type="submit">Salvar usuário</button><a class="botao botao-secundario" href="listar_usuarios.php">Cancelar</a></div>
</form>
</main></body></html>
