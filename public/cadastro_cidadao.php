<?php
require_once __DIR__ . '/_auth.php';
exigir_login();
$titulo = 'Cadastrar cidadão';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titulo) ?> | Portal de Transparência</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<main class="container container-form">
    <header class="topo">
        <div>
            <p class="marca">Portal de Transparência e Acompanhamento de Benefícios Sociais</p>
            <h1><?= e($titulo) ?></h1>
            <p class="subtitulo">Preencha os dados para registrar um cidadão.</p>
        </div>
        <a class="botao botao-secundario" href="listar_cidadaos.php">Voltar à lista</a>
    </header>

    <?php mostrar_flash(); ?>

    <form action="salvar_cidadao.php" method="POST" class="formulario">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <div class="campo campo-largo">
            <label for="nome">Nome completo *</label>
            <input id="nome" name="nome" type="text" maxlength="150" required autocomplete="name">
        </div>
        <div class="campo">
            <label for="cpf">CPF (somente números) *</label>
            <input id="cpf" name="cpf" type="text" inputmode="numeric" maxlength="11"
                   pattern="[0-9]{11}" title="Digite os 11 números do CPF." required>
        </div>
        <div class="campo">
            <label for="data_nascimento">Data de nascimento *</label>
            <input id="data_nascimento" name="data_nascimento" type="date" max="<?= date('Y-m-d') ?>" required>
        </div>
        <div class="campo">
            <label for="telefone">Telefone</label>
            <input id="telefone" name="telefone" type="tel" maxlength="20">
        </div>
        <div class="campo">
            <label for="email">E-mail</label>
            <input id="email" name="email" type="email" maxlength="150" autocomplete="email">
        </div>
        <div class="campo campo-largo">
            <label for="endereco">Endereço</label>
            <textarea id="endereco" name="endereco" maxlength="255" rows="3"></textarea>
        </div>
        <div class="acoes-form campo-largo">
            <button class="botao botao-principal" type="submit">Cadastrar cidadão</button>
            <a class="botao botao-secundario" href="listar_cidadaos.php">Cancelar</a>
        </div>
    </form>
    <p class="nota">* Campos obrigatórios. Utilize dados fictícios durante os testes.</p>
</main>
</body>
</html>
