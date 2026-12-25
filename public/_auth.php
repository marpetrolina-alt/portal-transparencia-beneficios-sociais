<?php
require_once __DIR__ . '/_init.php';

function usuario_atual(): ?array
{
    return $_SESSION['usuario'] ?? null;
}

function exigir_login(): void
{
    if (!usuario_atual()) {
        flash('erro', 'Faça login para acessar o sistema.');
        redirecionar('login.php');
    }
}

function exigir_admin(): void
{
    exigir_login();
    if (($_SESSION['usuario']['perfil'] ?? '') !== 'administrador') {
        http_response_code(403);
        exit('Acesso negado. Esta área é exclusiva do administrador.');
    }
}
