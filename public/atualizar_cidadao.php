<?php
require_once __DIR__ . '/_auth.php';
exigir_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método não permitido.');
}
validar_csrf();

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$nome = trim((string)($_POST['nome'] ?? ''));
$cpf = trim((string)($_POST['cpf'] ?? ''));
$data = trim((string)($_POST['data_nascimento'] ?? ''));
$telefone = trim((string)($_POST['telefone'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$endereco = trim((string)($_POST['endereco'] ?? ''));

if (!$id || $id < 1 || $nome === '' || mb_strlen($nome) > 150 ||
    !preg_match('/^[0-9]{11}$/', $cpf) || !validar_data($data) ||
    mb_strlen($telefone) > 20 || mb_strlen($email) > 150 ||
    mb_strlen($endereco) > 255 ||
    ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL))) {
    flash('erro', 'Verifique os campos informados.');
    redirecionar($id ? 'editar_cidadao.php?id=' . $id : 'listar_cidadaos.php');
}

try {
    $sql = 'UPDATE cidadaos SET nome = :nome, cpf = :cpf,
            data_nascimento = :data, telefone = :telefone,
            email = :email, endereco = :endereco
            WHERE id = :id';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nome' => $nome,
        ':cpf' => $cpf,
        ':data' => $data,
        ':telefone' => $telefone !== '' ? $telefone : null,
        ':email' => $email !== '' ? $email : null,
        ':endereco' => $endereco !== '' ? $endereco : null,
        ':id' => $id
    ]);
    flash('sucesso', 'Cadastro atualizado com sucesso.');
    redirecionar('listar_cidadaos.php');
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    flash('erro', $ex->getCode() === '23000'
        ? 'Esse CPF já pertence a outro cadastro.'
        : 'Não foi possível atualizar o cadastro.');
    redirecionar('editar_cidadao.php?id=' . $id);
}
