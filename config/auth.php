<?php
require_once __DIR__ . '/supabase.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => APP_BASE_PATH ?: '/',
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

function app_url(string $path = ''): string
{
    return rtrim(APP_BASE_PATH, '/') . '/' . ltrim($path, '/');
}
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
function current_admin(): ?array
{
    return $_SESSION['admin'] ?? null;
}
function current_token(): ?string
{
    return $_SESSION['access_token'] ?? null;
}

function clear_admin_session(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'] ?? '', $p['secure'], $p['httponly']);
    }
    session_destroy();
}

function refresh_admin_session(): bool
{
    if (empty($_SESSION['refresh_token']))
        return false;
    if (!empty($_SESSION['expires_at']) && $_SESSION['expires_at'] > time() + 60)
        return true;

    $result = sb_auth_request('token?grant_type=refresh_token', ['refresh_token' => $_SESSION['refresh_token']]);
    if (!$result['ok'] || empty($result['data']['access_token'])) {
        clear_admin_session();
        return false;
    }
    $_SESSION['access_token'] = $result['data']['access_token'];
    $_SESSION['refresh_token'] = $result['data']['refresh_token'] ?? $_SESSION['refresh_token'];
    $_SESSION['expires_at'] = time() + (int) ($result['data']['expires_in'] ?? 3600);
    return true;
}

function require_login(): void
{
    if (!current_admin() || !refresh_admin_session()) {
        header('Location: ' . app_url('admin/login.php'));
        exit;
    }
}
function require_roles(array $roles): void
{
    require_login();
    if (!in_array(current_admin()['role'] ?? '', $roles, true)) {
        http_response_code(403);
        exit('403 - Kamu tidak memiliki izin untuk mengakses halaman ini.');
    }
}
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token']))
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}
function verify_csrf(): bool
{
    return isset($_POST['csrf_token'], $_SESSION['csrf_token']) &&
        hash_equals($_SESSION['csrf_token'], (string) $_POST['csrf_token']);
}
function admin_can_manage_division(?string $divisionId): bool
{
    $admin = current_admin();
    if (!$admin)
        return false;
    if (in_array($admin['role'], ['super_admin', 'admin_himti'], true))
        return true;
    return $admin['role'] === 'admin_divisi' && $divisionId && $divisionId === ($admin['division_id'] ?? null);
}
function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}
function get_flash(): ?array
{
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}
