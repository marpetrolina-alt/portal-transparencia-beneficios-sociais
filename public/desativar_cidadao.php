<?php
require_once __DIR__ . '/_auth.php';
exigir_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método não permitido.');
}
validar_csrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    flash('erro', 'Identificador inválido.');
    redirecionar('listar_cidadaos.php');
}
$stmt = $pdo->prepare("UPDATE cidadaos SET status = 'inativo' WHERE id = :id");
$stmt->execute([':id' => $id]);
flash('sucesso', $stmt->rowCount() ? 'Cadastro desativado. O histórico foi preservado.' : 'Nenhuma alteração realizada.');
redirecionar('listar_cidadaos.php');
