<?php
require_once __DIR__ . '/_init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método não permitido.');
}
validar_csrf();

$email = trim((string)($_POST['email'] ?? ''));
$senha = (string)($_POST['senha'] ?? '');

$stmt = $pdo->prepare("SELECT id, nome, email, senha, perfil, status FROM usuarios WHERE email = :email LIMIT 1");
$stmt->execute([':email' => $email]);
$usuario = $stmt->fetch();

if (!$usuario || $usuario['status'] !== 'ativo' || !password_verify($senha, $usuario['senha'])) {
    flash('erro', 'E-mail ou senha inválidos, ou usuário inativo.');
    redirecionar('login.php');
}

session_regenerate_id(true);
$_SESSION['usuario'] = [
    'id' => (int)$usuario['id'],
    'nome' => $usuario['nome'],
    'email' => $usuario['email'],
    'perfil' => $usuario['perfil']
];
flash('sucesso', 'Login realizado com sucesso.');
redirecionar('painel.php');
