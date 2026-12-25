<?php
require_once __DIR__ . '/_auth.php';
exigir_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Método não permitido.'); }
validar_csrf();

$nome = trim((string)($_POST['nome'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$senha = (string)($_POST['senha'] ?? '');
$perfil = (string)($_POST['perfil'] ?? '');

if ($nome === '' || mb_strlen($nome) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    mb_strlen($email) > 150 || strlen($senha) < 8 ||
    !in_array($perfil, ['administrador', 'atendente'], true)) {
    flash('erro', 'Confira os dados. A senha deve ter pelo menos 8 caracteres.');
    redirecionar('novo_usuario.php');
}
try {
    $stmt = $pdo->prepare('INSERT INTO usuarios (nome, email, senha, perfil) VALUES (:nome, :email, :senha, :perfil)');
    $stmt->execute([':nome'=>$nome, ':email'=>$email, ':senha'=>password_hash($senha, PASSWORD_DEFAULT), ':perfil'=>$perfil]);
    flash('sucesso', 'Usuário cadastrado com sucesso.');
    redirecionar('listar_usuarios.php');
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    flash('erro', $ex->getCode() === '23000' ? 'Este e-mail já está cadastrado.' : 'Não foi possível cadastrar o usuário.');
    redirecionar('novo_usuario.php');
}
