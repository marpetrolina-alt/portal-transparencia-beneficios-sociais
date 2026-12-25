<?php
require_once __DIR__ . '/_auth.php';
exigir_admin();

$stmt = $pdo->query('SELECT id, nome, email, perfil, status, criado_em FROM usuarios ORDER BY id DESC');
$usuarios = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuários | Portal de Transparência</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<main class="container">
    <header class="topo">
        <div>
            <p class="marca">Portal de Transparência e Acompanhamento de Benefícios Sociais</p>
            <h1>Usuários do sistema</h1>
            <p class="subtitulo">Área exclusiva do administrador.</p>
        </div>
        <div class="acoes-form">
            <a class="botao botao-principal" href="novo_usuario.php">+ Novo usuário</a>
            <a class="botao botao-secundario" href="painel.php">Voltar ao painel</a>
        </div>
    </header>
    <?php mostrar_flash(); ?>
    <section class="indicadores">
        <div class="indicador"><span>Total de usuários</span><strong><?= count($usuarios) ?></strong></div>
        <div class="indicador"><span>Ativos</span><strong><?= count(array_filter($usuarios, fn($u) => $u['status'] === 'ativo')) ?></strong></div>
        <div class="indicador"><span>Inativos</span><strong><?= count(array_filter($usuarios, fn($u) => $u['status'] === 'inativo')) ?></strong></div>
    </section>
    <div class="tabela-responsiva">
        <table>
            <thead><tr><th>ID</th><th>Nome</th><th>E-mail</th><th>Perfil</th><th>Status</th><th>Ações</th></tr></thead>
            <tbody>
            <?php if (!$usuarios): ?>
                <tr><td colspan="6" class="vazio">Nenhum usuário cadastrado.</td></tr>
            <?php else: foreach ($usuarios as $u): ?>
                <tr>
                    <td><?= (int)$u['id'] ?></td>
                    <td><?= e($u['nome']) ?></td>
                    <td><?= e($u['email']) ?></td>
                    <td><?= e(ucfirst($u['perfil'])) ?></td>
                    <td><span class="status <?= $u['status'] === 'ativo' ? 'status-ativo' : 'status-inativo' ?>"><?= e(ucfirst($u['status'])) ?></span></td>
                    <td class="acoes-tabela">
                        <a class="acao acao-editar" href="editar_usuario.php?id=<?= (int)$u['id'] ?>">Editar</a>
                        <?php if ($u['status'] === 'ativo'): ?>
                        <form action="alterar_status_usuario.php" method="POST" onsubmit="return confirm('Deseja desativar este usuário?');">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                            <input type="hidden" name="status" value="inativo">
                            <button class="acao acao-desativar" type="submit">Desativar</button>
                        </form>
                        <?php else: ?>
                        <form action="alterar_status_usuario.php" method="POST" onsubmit="return confirm('Deseja reativar este usuário?');">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                            <input type="hidden" name="status" value="ativo">
                            <button class="acao acao-reativar" type="submit">Reativar</button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
    <p class="nota">O usuário conectado não pode desativar a própria conta.</p>
</main>
</body>
</html>
