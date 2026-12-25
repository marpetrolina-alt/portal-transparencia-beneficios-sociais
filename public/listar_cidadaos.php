
<?php
require_once __DIR__ . '/_auth.php';
exigir_login();

$filtro = trim((string)($_GET['busca'] ?? ''));

$sql = 'SELECT id, nome, cpf, data_nascimento, telefone, status
        FROM cidadaos';

$params = [];

if ($filtro !== '') {
    $sql .= ' WHERE nome LIKE :busca_nome OR cpf LIKE :busca_cpf';

    $params[':busca_nome'] = '%' . $filtro . '%';
    $params[':busca_cpf'] = '%' . $filtro . '%';
}

$sql .= ' ORDER BY id DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$cidadaos = $stmt->fetchAll();

// Indicadores gerais
$totalRegistros = (int)$pdo->query(
    'SELECT COUNT(*) FROM cidadaos'
)->fetchColumn();

$totalAtivos = (int)$pdo->query(
    "SELECT COUNT(*) FROM cidadaos WHERE status = 'ativo'"
)->fetchColumn();

$totalInativos = (int)$pdo->query(
    "SELECT COUNT(*) FROM cidadaos WHERE status = 'inativo'"
)->fetchColumn();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cidadãos cadastrados | Portal de Transparência</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<main class="container">
    <header class="topo topo-lista">
        <div>
            <p class="marca">Portal de Transparência e Acompanhamento de Benefícios Sociais</p>
            <h1>Cidadãos cadastrados</h1>
            <p class="subtitulo">Gerencie os registros de cidadãos do sistema.</p>
        </div>
        <a class="botao botao-principal" href="cadastro_cidadao.php">+ Novo cidadão</a>
    </header>

    <?php mostrar_flash(); ?>

    <section class="indicadores">
        <div class="indicador">
            <span>Total de registros</span>
            <strong><?= $totalRegistros ?></strong>
        </div>
        <div class="indicador">
            <span>Cadastros ativos</span>
            <strong><?= $totalAtivos ?></strong>
        </div>
        <div class="indicador">
            <span>Cadastros inativos</span>
            <strong><?= $totalInativos ?></strong>
        </div>
    </section>

    <form method="GET" action="listar_cidadaos.php" class="busca">
        <label class="sr-only" for="busca">Buscar por nome ou CPF</label>
        <input
            id="busca"
            name="busca"
            type="search"
            placeholder="Buscar por nome ou CPF..."
            value="<?= e($filtro) ?>"
        >
        <button class="botao botao-principal" type="submit">Buscar</button>

        <?php if ($filtro !== ''): ?>
            <a class="botao botao-secundario" href="listar_cidadaos.php">Limpar</a>
        <?php endif; ?>
    </form>

    <div class="tabela-responsiva">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>CPF</th>
                    <th>Nascimento</th>
                    <th>Telefone</th>
                    <th>Situação</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$cidadaos): ?>
                <tr>
                    <td colspan="7" class="vazio">Nenhum cidadão encontrado.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($cidadaos as $c): ?>
                    <tr>
                        <td><?= (int)$c['id'] ?></td>
                        <td><?= e($c['nome']) ?></td>
                        <td><?= e($c['cpf']) ?></td>
                        <td><?= e(date('d/m/Y', strtotime($c['data_nascimento']))) ?></td>
                        <td><?= e($c['telefone']) ?></td>
                        <td>
                            <span class="status <?= $c['status'] === 'ativo' ? 'status-ativo' : 'status-inativo' ?>">
                                <?= e(ucfirst($c['status'])) ?>
                            </span>
                        </td>
                        <td class="acoes-tabela">
                            <a class="acao acao-editar"
                               href="editar_cidadao.php?id=<?= (int)$c['id'] ?>">
                                Editar
                            </a>

                            <?php if ($c['status'] === 'ativo'): ?>
                                <form action="desativar_cidadao.php" method="POST"
                                      onsubmit="return confirm('Deseja desativar este cadastro?');">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                                    <button class="acao acao-desativar" type="submit">Desativar</button>
                                </form>
                            <?php else: ?>
                                <form action="reativar_cidadao.php" method="POST"
                                      onsubmit="return confirm('Deseja reativar este cadastro?');">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                                    <button class="acao acao-reativar" type="submit">Reativar</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <p class="nota">
        A desativação preserva o registro no banco de dados;
        nenhum cidadão é apagado definitivamente.
    </p>
</main>
</body>
</html>
