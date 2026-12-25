<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validar_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || empty($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(403);
        exit('Solicitação inválida. Atualize a página e tente novamente.');
    }
}

function flash(string $tipo, string $mensagem): void
{
    $_SESSION['flash'] = ['tipo' => $tipo, 'mensagem' => $mensagem];
}

function mostrar_flash(): void
{
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        $tipo = $flash['tipo'] === 'sucesso' ? 'sucesso' : 'erro';
        echo '<div class="alerta ' . $tipo . '">' . e($flash['mensagem']) . '</div>';
    }
}

function redirecionar(string $pagina): never
{
    header('Location: ' . $pagina);
    exit;
}

function validar_data(string $data): bool
{
    $obj = DateTime::createFromFormat('Y-m-d', $data);
    return $obj !== false && $obj->format('Y-m-d') === $data
        && $data <= date('Y-m-d');
}
