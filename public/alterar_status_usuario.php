<?php
require_once __DIR__ . '/_auth.php';
exigir_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Método não permitido.'); }
validar_csrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$status = (string)($_POST['status'] ?? '');
if (!$id || $id < 1 || !in_array($status,['ativo','inativo'],true)) {
    flash('erro','Dados inválidos.'); redirecionar('listar_usuarios.php');
}
if ((int)$_SESSION['usuario']['id'] === $id && $status === 'inativo') {
    flash('erro','Você não pode desativar sua própria conta.'); redirecionar('listar_usuarios.php');
}
$stmt=$pdo->prepare('UPDATE usuarios SET status=:status WHERE id=:id');
$stmt->execute([':status'=>$status,':id'=>$id]);
flash('sucesso',$status==='ativo'?'Usuário reativado.':'Usuário desativado.');
redirecionar('listar_usuarios.php');
