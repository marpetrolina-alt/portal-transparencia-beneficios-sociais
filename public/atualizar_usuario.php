<?php
require_once __DIR__ . '/_auth.php';
exigir_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Método não permitido.'); }
validar_csrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$nome = trim((string)($_POST['nome'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$perfil = (string)($_POST['perfil'] ?? '');
$senha = (string)($_POST['senha'] ?? '');
if (!$id || $id < 1 || $nome === '' || mb_strlen($nome)>150 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email)>150 ||
    !in_array($perfil, ['administrador','atendente'], true) ||
    ($senha !== '' && strlen($senha)<8)) {
    flash('erro','Confira os dados informados.');
    redirecionar($id ? 'editar_usuario.php?id='.$id : 'listar_usuarios.php');
}
try {
    if ($senha !== '') {
        $sql = 'UPDATE usuarios SET nome=:nome,email=:email,perfil=:perfil,senha=:senha WHERE id=:id';
        $params = [':nome'=>$nome,':email'=>$email,':perfil'=>$perfil,':senha'=>password_hash($senha,PASSWORD_DEFAULT),':id'=>$id];
    } else {
        $sql = 'UPDATE usuarios SET nome=:nome,email=:email,perfil=:perfil WHERE id=:id';
        $params = [':nome'=>$nome,':email'=>$email,':perfil'=>$perfil,':id'=>$id];
    }
    $stmt=$pdo->prepare($sql); $stmt->execute($params);
    if ((int)($_SESSION['usuario']['id'] ?? 0) === $id) {
        $_SESSION['usuario']['nome']=$nome;
        $_SESSION['usuario']['email']=$email;
        $_SESSION['usuario']['perfil']=$perfil;
    }
    flash('sucesso','Usuário atualizado com sucesso.');
    redirecionar('listar_usuarios.php');
} catch(PDOException $ex) {
    error_log($ex->getMessage());
    flash('erro',$ex->getCode()==='23000'?'Este e-mail já está em uso.':'Não foi possível atualizar o usuário.');
    redirecionar('editar_usuario.php?id='.$id);
}
