
<?php

require_once __DIR__ . '/../../config/database.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

header('Content-Type: application/json; charset=utf-8');

function responder(int $codigo, array $dados): void
{
    http_response_code($codigo);
    echo json_encode($dados, JSON_UNESCAPED_UNICODE);
    exit;
}

function validarDados($nome, $cpf, $dataNascimento, $email): void
{
    if ($nome === '' || $cpf === '' || $dataNascimento === '') {
        responder(422, [
            'sucesso' => false,
            'mensagem' => 'Nome, CPF e data de nascimento são obrigatórios.'
        ]);
    }

    if (!preg_match('/^[0-9]{11}$/', $cpf)) {
        responder(422, [
            'sucesso' => false,
            'mensagem' => 'O CPF deve conter exatamente 11 números.'
        ]);
    }

    $data = DateTime::createFromFormat('!Y-m-d', $dataNascimento);
    $erros = DateTime::getLastErrors();

    if (
        !$data ||
        $data->format('Y-m-d') !== $dataNascimento ||
        ($erros !== false &&
            ($erros['warning_count'] > 0 || $erros['error_count'] > 0))
    ) {
        responder(422, [
            'sucesso' => false,
            'mensagem' => 'Data inválida. Utilize AAAA-MM-DD.'
        ]);
    }

    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        responder(422, [
            'sucesso' => false,
            'mensagem' => 'E-mail inválido.'
        ]);
    }
}

try {

    // AUTENTICAÇÃO: VERIFICAR SESSÃO
    if (empty($_SESSION['usuario']['id'])) {
        responder(401, [
            'sucesso' => false,
            'mensagem' => 'Não autenticado. Faça login no portal.'
        ]);
    }

    // VERIFICAR SE O USUÁRIO CONTINUA ATIVO
    $stmtUsuario = $pdo->prepare(
        "SELECT id FROM usuarios
         WHERE id = :id AND status = 'ativo'"
    );

    $stmtUsuario->execute([
        ':id' => $_SESSION['usuario']['id']
    ]);

    if (!$stmtUsuario->fetch()) {
        $_SESSION = [];
        session_destroy();

        responder(401, [
            'sucesso' => false,
            'mensagem' => 'Usuário inativo ou sessão inválida.'
        ]);
    }

    $metodo = $_SERVER['REQUEST_METHOD'];

    // PROTEÇÃO CSRF PARA OPERAÇÕES QUE ALTERAM DADOS
    if (in_array($metodo, ['POST', 'PUT', 'DELETE'], true)) {

        $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

        if (
            !is_string($token) ||
            empty($_SESSION['csrf_token']) ||
            !hash_equals($_SESSION['csrf_token'], $token)
        ) {
            responder(403, [
                'sucesso' => false,
                'mensagem' => 'Token CSRF inválido ou ausente.'
            ]);
        }
    }

    // GET - CONSULTAR CIDADÃOS
    if ($metodo === 'GET') {

        $tokenCSRF = $_SESSION['csrf_token'] ?? '';

        if (!$tokenCSRF) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            $tokenCSRF = $_SESSION['csrf_token'];
        }

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (isset($_GET['id'])) {

            if ($id === false || $id === null || $id <= 0) {
                responder(400, [
                    'sucesso' => false,
                    'mensagem' => 'ID inválido.'
                ]);
            }

            $stmt = $pdo->prepare(
                'SELECT id, nome, status
                 FROM cidadaos WHERE id = :id'
            );

            $stmt->execute([':id' => $id]);
            $cidadao = $stmt->fetch();

            if (!$cidadao) {
                responder(404, [
                    'sucesso' => false,
                    'mensagem' => 'Cidadão não encontrado.'
                ]);
            }

            responder(200, [
                'sucesso' => true,
                'csrf_token' => $tokenCSRF,
                'dados' => $cidadao
            ]);
        }

        $stmt = $pdo->query(
            'SELECT id, nome, status
             FROM cidadaos ORDER BY id DESC'
        );

        $cidadaos = $stmt->fetchAll();

        responder(200, [
            'sucesso' => true,
            'csrf_token' => $tokenCSRF,
            'total' => count($cidadaos),
            'dados' => $cidadaos
        ]);
    }

    // POST - CADASTRAR CIDADÃO
    if ($metodo === 'POST') {

        $dados = json_decode(file_get_contents('php://input'), true);

        if (!is_array($dados)) {
            responder(400, [
                'sucesso' => false,
                'mensagem' => 'JSON inválido.'
            ]);
        }

        $nome = trim((string)($dados['nome'] ?? ''));
        $cpf = trim((string)($dados['cpf'] ?? ''));
        $dataNascimento = trim((string)($dados['data_nascimento'] ?? ''));
        $telefone = trim((string)($dados['telefone'] ?? ''));
        $email = trim((string)($dados['email'] ?? ''));
        $endereco = trim((string)($dados['endereco'] ?? ''));

        validarDados($nome, $cpf, $dataNascimento, $email);

        $stmt = $pdo->prepare(
            'INSERT INTO cidadaos
             (nome, cpf, data_nascimento, telefone, email, endereco)
             VALUES
             (:nome, :cpf, :data_nascimento, :telefone, :email, :endereco)'
        );

        $stmt->execute([
            ':nome' => $nome,
            ':cpf' => $cpf,
            ':data_nascimento' => $dataNascimento,
            ':telefone' => $telefone !== '' ? $telefone : null,
            ':email' => $email !== '' ? $email : null,
            ':endereco' => $endereco !== '' ? $endereco : null
        ]);

        responder(201, [
            'sucesso' => true,
            'mensagem' => 'Cidadão cadastrado com sucesso.',
            'id' => (int)$pdo->lastInsertId()
        ]);
    }

    // PUT - ATUALIZAR CIDADÃO
    if ($metodo === 'PUT') {

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if ($id === false || $id === null || $id <= 0) {
            responder(400, [
                'sucesso' => false,
                'mensagem' => 'Informe um ID válido na URL.'
            ]);
        }

        $dados = json_decode(file_get_contents('php://input'), true);

        if (!is_array($dados)) {
            responder(400, [
                'sucesso' => false,
                'mensagem' => 'JSON inválido.'
            ]);
        }

        $nome = trim((string)($dados['nome'] ?? ''));
        $cpf = trim((string)($dados['cpf'] ?? ''));
        $dataNascimento = trim((string)($dados['data_nascimento'] ?? ''));
        $telefone = trim((string)($dados['telefone'] ?? ''));
        $email = trim((string)($dados['email'] ?? ''));
        $endereco = trim((string)($dados['endereco'] ?? ''));

        validarDados($nome, $cpf, $dataNascimento, $email);

        $verificar = $pdo->prepare(
            'SELECT id FROM cidadaos WHERE id = :id'
        );

        $verificar->execute([':id' => $id]);

        if (!$verificar->fetch()) {
            responder(404, [
                'sucesso' => false,
                'mensagem' => 'Cidadão não encontrado.'
            ]);
        }

        $stmt = $pdo->prepare(
            'UPDATE cidadaos
             SET nome = :nome,
                 cpf = :cpf,
                 data_nascimento = :data_nascimento,
                 telefone = :telefone,
                 email = :email,
                 endereco = :endereco
             WHERE id = :id'
        );

        $stmt->execute([
            ':nome' => $nome,
            ':cpf' => $cpf,
            ':data_nascimento' => $dataNascimento,
            ':telefone' => $telefone !== '' ? $telefone : null,
            ':email' => $email !== '' ? $email : null,
            ':endereco' => $endereco !== '' ? $endereco : null,
            ':id' => $id
        ]);

        responder(200, [
            'sucesso' => true,
            'mensagem' => 'Cidadão atualizado com sucesso.',
            'id' => $id
        ]);
    }

    // DELETE - DESATIVAR CIDADÃO
    if ($metodo === 'DELETE') {

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if ($id === false || $id === null || $id <= 0) {
            responder(400, [
                'sucesso' => false,
                'mensagem' => 'Informe um ID válido na URL.'
            ]);
        }

        $verificar = $pdo->prepare(
            'SELECT id, status FROM cidadaos WHERE id = :id'
        );

        $verificar->execute([':id' => $id]);
        $cidadao = $verificar->fetch();

        if (!$cidadao) {
            responder(404, [
                'sucesso' => false,
                'mensagem' => 'Cidadão não encontrado.'
            ]);
        }

        if ($cidadao['status'] === 'inativo') {
            responder(200, [
                'sucesso' => true,
                'mensagem' => 'Este cidadão já está inativo.',
                'id' => $id
            ]);
        }

        $stmt = $pdo->prepare(
            "UPDATE cidadaos SET status = 'inativo' WHERE id = :id"
        );

        $stmt->execute([':id' => $id]);

        responder(200, [
            'sucesso' => true,
            'mensagem' => 'Cidadão desativado com sucesso.',
            'id' => $id
        ]);
    }

    responder(405, [
        'sucesso' => false,
        'mensagem' => 'Método não permitido.'
    ]);

} catch (PDOException $e) {

    error_log($e->getMessage());

    if ($e->getCode() === '23000') {
        responder(409, [
            'sucesso' => false,
            'mensagem' => 'Este CPF já está cadastrado.'
        ]);
    }

    responder(500, [
        'sucesso' => false,
        'mensagem' => 'Erro ao processar a solicitação.'
    ]);
}
