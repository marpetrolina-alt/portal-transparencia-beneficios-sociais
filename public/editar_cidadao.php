<?php
require_once __DIR__ . '/_auth.php';
exigir_login();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400);
    exit('Identificador inválido.');
}
$stmt = $pdo->prepare('SELECT id, nome, cpf, data_nascimento, telefone, email, endereco, status FROM cidadaos WHERE id = :id');
$stmt->execute([':id' => $id]);
$c = $stmt->fetch();
if (!$c) {
    http_response_code(404);
    exit('Cidadão não encontrado.');
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar cidadão | Portal de Transparência</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<main class="container container-form">
    <header class="topo">
        <div>
            <p class="marca">Portal de Transparência e Acompanhamento de Benefícios Sociais</p>
            <h1>Editar cidadão</h1>
            <p class="subtitulo">Atualize as informações do cadastro #<?= (int)$c['id'] ?>.</p>
        </div>
        <a class="botao botao-secundario" href="listar_cidadaos.php">Voltar à lista</a>
    </header>
    <?php mostrar_flash(); ?>
    <form action="atualizar_cidadao.php" method="POST" class="formulario">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
        <div class="campo campo-largo">
            <label for="nome">Nome completo *</label>
            <input id="nome" name="nome" type="text" maxlength="150" value="<?= e($c['nome']) ?>" required>
        </div>
        <div class="campo">
            <label for="cpf">CPF (somente números) *</label>
            <input id="cpf" name="cpf" type="text" inputmode="numeric" maxlength="11"
                   pattern="[0-9]{11}" value="<?= e($c['cpf']) ?>" required>
        </div>
        <div class="campo">
            <label for="data_nascimento">Data de nascimento *</label>
            <input id="data_nascimento" name="data_nascimento" type="date" max="<?= date('Y-m-d') ?>"
                   value="<?= e($c['data_nascimento']) ?>" required>
        </div>
        <div class="campo">
            <label for="telefone">Telefone</label>
            <input id="telefone" name="telefone" type="tel" maxlength="20" value="<?= e($c['telefone']) ?>">
        </div>
        <div class="campo">
            <label for="email">E-mail</label>
            <input id="email" name="email" type="email" maxlength="150" value="<?= e($c['email']) ?>">
        </div>
        <div class="campo campo-largo">
            <label for="endereco">Endereço</label>
            <textarea id="endereco" name="endereco" maxlength="255" rows="3"><?= e($c['endereco']) ?></textarea>
        </div>
        <div class="campo campo-largo">
            <span class="rotulo">Situação atual</span>
            <span class="status <?= $c['status'] === 'ativo' ? 'status-ativo' : 'status-inativo' ?>"><?= e(ucfirst($c['status'])) ?></span>
            <small>A situação é alterada pelos botões de desativar/reativar na listagem.</small>
        </div>
        <div class="acoes-form campo-largo">
            <button class="botao botao-principal" type="submit">Salvar alterações</button>
            <a class="botao botao-secundario" href="listar_cidadaos.php">Cancelar</a>
        </div>
    </form>
</main>
</body>
</html>
