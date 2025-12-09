<?php
require_once __DIR__ . '/../../app/auth.php';
require_once __DIR__ . '/../../app/database.php';

$error = null;
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm_password = trim($_POST['confirm_password'] ?? '');
    $name = trim($_POST['name'] ?? '');

    // Validasyon
    if (empty($email) || empty($password)) {
        $error = 'E-posta ve şifre gereklidir.';
    } elseif ($password !== $confirm_password) {
        $error = 'Şifreler eşleşmiyor.';
    } elseif (strlen($password) < 6) {
        $error = 'Şifre en az 6 karakterden oluşmalıdır.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Geçerli bir e-posta adresi girin.';
    } else {
        global $db;
        
        try {
            // E-posta zaten var mı kontrol et
            $checkStmt = $db->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
            $checkStmt->execute([$email]);
            
            if ($checkStmt->fetch()) {
                $error = 'Bu e-posta adresi zaten kayıtlı.';
            } else {
                // Yeni kullanıcı ekle
                $hash = password_hash($password, PASSWORD_BCRYPT);
                $insertStmt = $db->prepare("INSERT INTO users (email, password, name, is_active) VALUES (?, ?, ?, 1)");
                
                if ($insertStmt->execute([$email, $hash, $name ?: $email])) {
                    $success = 'Başarıyla kaydolunuz! Şimdi giriş yapabilirsiniz.';
                    // Form'u temizle
                    $email = $password = $confirm_password = $name = '';
                } else {
                    $error = 'Kayıt işlemi başarısız oldu. Lütfen daha sonra tekrar deneyin.';
                }
            }
        } catch (Exception $e) {
            $error = 'Bir hata oluştu: ' . $e->getMessage();
        }
    }
}

?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kayıt Ol - Yönetim Paneli</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link rel="stylesheet" href="<?= public_url('assets/lib/bootstrap/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= public_url('assets/lib/bootstrap/css/bootstrap-icons.css') ?>">
    <link rel="stylesheet" href="<?= public_url('assets/style.min.css') ?>">
</head>
<body class="bg-light">
<div class="container" style="max-width: 420px; margin-top: 60px;">
    <div class="card card-shadow border-0 p-4">
        <h1 class="h4 mb-3 text-center">📝 Yeni Hesap Oluştur</h1>
        <p class="text-center text-muted mb-4">Yönetim paneline katılın</p>

        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <strong>Hata!</strong> <?= e($error) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <strong>Başarı!</strong> <?= e($success) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <div class="text-center">
                <a href="login.php" class="btn btn-dark w-100">Giriş Yap</a>
            </div>
        <?php else: ?>
            <form method="post">
                <div class="mb-3">
                    <label class="form-label fw-bold">Ad Soyad (İsteğe Bağlı)</label>
                    <input type="text" class="form-control" name="name" placeholder="Adınız Soyadınız" value="<?= e($name ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">E-posta Adresi</label>
                    <input type="email" class="form-control" name="email" placeholder="admin@example.com" value="<?= e($email ?? '') ?>" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Şifre</label>
                    <input type="password" class="form-control" name="password" placeholder="En az 6 karakter" required>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold">Şifre Tekrarı</label>
                    <input type="password" class="form-control" name="confirm_password" placeholder="Şifreyi tekrar girin" required>
                </div>
                <button type="submit" class="btn btn-dark w-100 fw-bold py-2">
                    <i class="bi bi-person-plus"></i> Kayıt Ol
                </button>
            </form>

            <hr class="my-4">
            <p class="text-center text-muted small">
                Zaten hesabın var mı? 
                <a href="login.php" class="text-decoration-none fw-bold">Giriş Yap</a>
            </p>
        <?php endif; ?>

        <hr class="my-4">
        <p class="text-center text-muted small mb-0">
            © 2025 Yönetim Paneli. Tüm hakları saklıdır.
        </p>
    </div>
</div>

<script src="<?= public_url('assets/lib/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>
