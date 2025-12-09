<?php
require_once __DIR__ . '/../../../app/auth.php';
require_once __DIR__ . '/../../../app/csrf.php';

$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

// CSRF token kontrol et (opsiyonel, form'da token yoksa)
// verify_csrf();

if (login($email, $password)) {
    $_SESSION['success'] = 'Başarıyla giriş yaptınız!';
    redirect('../../dashboard/index.php');
} else {
    redirect('../login.php?error=invalid');
}
