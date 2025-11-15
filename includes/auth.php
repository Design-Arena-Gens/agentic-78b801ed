<?php
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/db.php';

function current_user() {
    return $_SESSION['user'] ?? null;
}

function require_login(): void {
    if (!isset($_SESSION['user'])) {
        header('Location: /index.php');
        exit;
    }
}

function has_role(string $role): bool {
    $user = current_user();
    if (!$user) return false;
    return in_array($user['role'], [$role, 'Admin'], true);
}

function require_role(string $role): void {
    if (!has_role($role)) {
        http_response_code(403);
        echo 'Forbidden';
        exit;
    }
}

function login(string $email, string $password): bool {
    $db = get_db_connection();
    $stmt = $db->prepare('SELECT id, client_id, name, email, role, password_hash FROM users WHERE email = ? LIMIT 1');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $res = $stmt->get_result();
    $user = $res->fetch_assoc();
    if ($user && password_verify($password, $user['password_hash'])) {
        unset($user['password_hash']);
        $_SESSION['user'] = $user;
        if ($user['role'] !== 'Admin') {
            $_SESSION['client_id'] = (int)$user['client_id'];
        }
        return true;
    }
    return false;
}

function logout(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params['path'], $params['domain'], $params['secure'], $params['httponly']
        );
    }
    session_destroy();
}

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function verify_csrf(string $token): bool {
    return isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
}
