<?php
require_once __DIR__ . '/../../app/auth.php';

$error = $_GET['error'] ?? null;

if (is_logged_in()) {
    redirect('../dashboard/index.php');
}

?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Admin Giriş - Yönetim Paneli</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link rel="stylesheet" href="<?= public_url('assets/lib/bootstrap/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= public_url('assets/lib/bootstrap/css/bootstrap-icons.css') ?>">
    <link rel="stylesheet" href="<?= public_url('assets/style.min.css') ?>">
</head>
<body class="bg-light">
<div class="container" style="max-width: 420px; margin-top: 80px;">
    <div class="card card-shadow border-0 p-4">
        <h1 class="h4 mb-3 text-center">🔐 Yönetim Paneli</h1>
        <p class="text-center text-muted mb-4">Admin hesabıyla giriş yapın</p>

        <?php if ($error === 'invalid'): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <strong>Hata!</strong> E-posta veya şifre hatalı.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php elseif ($error === 'login_required'): ?>
            <div class="alert alert-warning alert-dismissible fade show">
                <strong>Uyarı!</strong> Lütfen giriş yapın.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <form action="actions/login.php" method="post">
            <div class="mb-3">
                <label class="form-label fw-bold">E-posta Adresi</label>
                <input type="email" class="form-control" name="email" placeholder="admin@example.com" required autofocus>
            </div>
            <div class="mb-4">
                <label class="form-label fw-bold">Şifre</label>
                <input type="password" class="form-control" name="password" placeholder="Şifrenizi giriniz" required>
            </div>
            <button type="submit" class="btn btn-dark w-100 fw-bold py-2">
                <i class="bi bi-lock"></i> Giriş Yap
            </button>
        </form>

        <hr class="my-4">
        <p class="text-center text-muted small">
            Henüz hesabın var mı? 
            <a href="signup.php" class="text-decoration-none fw-bold">Kayıt Ol</a>
        </p>

        <hr class="my-4">
        <p class="text-center text-muted small mb-0">
            © 2025 Yönetim Paneli. Tüm hakları saklıdır.
        </p>
    </div>
</div>

<script src="<?= public_url('assets/lib/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>
