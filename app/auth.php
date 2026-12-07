<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers.php';

function sessionStartSafe(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS'])]);
        session_start();
    }
}
sessionStartSafe();

function isLoggedIn(): bool { return isset($_SESSION['pegawai_id']); }
function currentUser(): ?array { return isLoggedIn() ? ($_SESSION['pegawai'] ?? null) : null; }
function requireLogin(): void {
    if (!isLoggedIn()) { header('Location: ' . url('admin/login.php')); exit; }
}
function requireAdmin(): void {
    requireLogin();
    if (($_SESSION['pegawai']['level'] ?? '') !== 'admin') {
        http_response_code(403);
        exit('Akses ditolak');
    }
}
function isAdmin(): bool { return ($_SESSION['pegawai']['level'] ?? '') === 'admin'; }
function csrfToken(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrfField(): string { return '<input type="hidden" name="csrf" value="' . e(csrfToken()) . '">'; }
function verifyCsrf(): bool {
    $token = $_POST['csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    return is_string($token) && isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
}
function flash(string $message, string $type = 'success'): void {
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}
function getFlash(): ?array {
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}
