<?php
require_once __DIR__ . '/_auth.php';
exigir_admin();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) { http_response_code(400); exit('Identificador inválido.'); }
$stmt = $pdo->prepare('SELECT id, nome, email, perfil, status FROM usuarios WHERE id = :id');
$stmt->execute([':id'=>$id]);
$u = $stmt->fetch();
if (!$u) { http_response_code(404); exit('Usuário não encontrado.'); }
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Editar usuário</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body><main class="container container-form">
<header class="topo"><div><p class="marca">Portal de Transparência</p><h1>Editar usuário</h1><p class="subtitulo">Atualize os dados do acesso.</p></div><a class="botao botao-secundario" href="listar_usuarios.php">Voltar</a></header>
<?php mostrar_flash(); ?>
<form action="atualizar_usuario.php" method="POST" class="formulario">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
<div class="campo campo-largo"><label for="nome">Nome completo *</label><input id="nome" name="nome" maxlength="150" value="<?= e($u['nome']) ?>" required></div>
<div class="campo campo-largo"><label for="email">E-mail *</label><input id="email" name="email" type="email" maxlength="150" value="<?= e($u['email']) ?>" required></div>
<div class="campo"><label for="perfil">Perfil *</label><select id="perfil" name="perfil" required><option value="atendente" <?= $u['perfil']==='atendente'?'selected':'' ?>>Atendente</option><option value="administrador" <?= $u['perfil']==='administrador'?'selected':'' ?>>Administrador</option></select></div>
<div class="campo"><label for="senha">Nova senha (opcional)</label><input id="senha" name="senha" type="password" minlength="8" autocomplete="new-password"><small>Deixe em branco para manter a senha atual.</small></div>
<div class="acoes-form campo-largo"><button class="botao botao-principal" type="submit">Salvar alterações</button><a class="botao botao-secundario" href="listar_usuarios.php">Cancelar</a></div>
</form></main></body></html>
