<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/functions.php';

function login(string $email, string $password): bool
{
    global $db;
    
    try {
        // Database'den kullanıcıyı ara
        $stmt = $db->prepare("SELECT id, email, password, name FROM users WHERE email = ? AND is_active = 1 LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['admin'] = [
                'id' => $user['id'],
                'email' => $user['email'],
                'name' => $user['name'],
                'logged_in' => true,
            ];
            return true;
        }
    } catch (Exception $e) {
        // DB hatası durumunda config'den fallback
        $config = require __DIR__ . '/config.php';
        $adminEmail = $config['auth']['admin_email'];
        $hash = $config['auth']['admin_password_hash'];

        if ($email === $adminEmail && password_verify($password, $hash)) {
            $_SESSION['admin'] = [
                'email' => $email,
                'logged_in' => true,
            ];
            return true;
        }
    }
    
    return false;
}

function logout(): void
{
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
}

function is_logged_in(): bool
{
    return isset($_SESSION['admin']['logged_in']) && $_SESSION['admin']['logged_in'] === true;
}

function require_login(): void
{
    if (!is_logged_in()) {
        $login_url = strpos($_SERVER['REQUEST_URI'], '/admin/') === 0 
            ? 'auth/login.php?error=login_required'
            : 'admin/auth/login.php?error=login_required';
        redirect($login_url);
    }
}
