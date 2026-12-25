<?php
require_once __DIR__ . '/_auth.php';
exigir_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método não permitido.');
}
validar_csrf();

$nome = trim((string)($_POST['nome'] ?? ''));
$cpf = trim((string)($_POST['cpf'] ?? ''));
$data = trim((string)($_POST['data_nascimento'] ?? ''));
$telefone = trim((string)($_POST['telefone'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$endereco = trim((string)($_POST['endereco'] ?? ''));

if ($nome === '' || mb_strlen($nome) > 150 ||
    !preg_match('/^[0-9]{11}$/', $cpf) || !validar_data($data) ||
    mb_strlen($telefone) > 20 || mb_strlen($email) > 150 ||
    mb_strlen($endereco) > 255 ||
    ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL))) {
    flash('erro', 'Verifique os campos. CPF deve conter 11 números e a data precisa ser válida.');
    redirecionar('cadastro_cidadao.php');
}

try {
    $sql = 'INSERT INTO cidadaos
        (nome, cpf, data_nascimento, telefone, email, endereco)
        VALUES (:nome, :cpf, :data, :telefone, :email, :endereco)';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nome' => $nome,
        ':cpf' => $cpf,
        ':data' => $data,
        ':telefone' => $telefone !== '' ? $telefone : null,
        ':email' => $email !== '' ? $email : null,
        ':endereco' => $endereco !== '' ? $endereco : null
    ]);
    flash('sucesso', 'Cidadão cadastrado com sucesso.');
    redirecionar('listar_cidadaos.php');
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    if ($ex->getCode() === '23000') {
        flash('erro', 'Este CPF já está cadastrado.');
    } else {
        flash('erro', 'Não foi possível cadastrar o cidadão.');
    }
    redirecionar('cadastro_cidadao.php');
}
