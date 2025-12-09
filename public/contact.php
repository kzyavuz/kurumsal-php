<?php
require_once __DIR__ . '/../app/functions.php';
require_once __DIR__ . '/../app/csrf.php';  
require_once __DIR__ . '/../core/ContactRepository.php';

$page_title = 'İletişim | ' . get_setting('site_name', 'Şirket Adı');
$meta_description = 'İletişim formu, adres ve diğer bilgiler.';

require_once __DIR__ . '/layout/header.php';

$contactRepo = new ContactRepository($db);
$success = false;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (!$name || !$email || !$message) {
        $error = 'Lütfen tüm alanları doldurun.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Lütfen geçerli bir e-posta adresi girin.';
    } else {
        $contactRepo->create([
            'name' => $name,
            'email' => $email,
            'message' => $message,
            'is_read' => 0,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        $success = true;
    }
}

$address = get_setting('contact_address', 'Adres bilgisi eklenmemiş.');
$phone = get_setting('contact_phone', 'Telefon eklenmemiş.');
$emailPublic = get_setting('contact_email', 'info@example.com');
?>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card card-shadow border-0 p-4">
            <h1 class="h4 mb-3">İletişim Formu</h1>

            <?php if ($success): ?>
                <div class="alert alert-success">Mesajınız alındı. En kısa sürede dönüş yapacağız.</div>
            <?php elseif ($error): ?>
                <div class="alert alert-danger"><?= e($error) ?></div>
            <?php endif; ?>

            <form method="post" novalidate>
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label for="name" class="form-label">Ad Soyad</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">E-posta</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="mb-3">
                    <label for="message" class="form-label">Mesajınız</label>
                    <textarea class="form-control" id="message" name="message" rows="4" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Gönder</button>
            </form>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card card-shadow border-0 p-4 mb-3">
            <h2 class="h5 mb-3">İletişim Bilgileri</h2>
            <p class="mb-1"><strong>Adres:</strong> <?= e($address) ?></p>
            <p class="mb-1"><strong>Telefon:</strong> <?= e($phone) ?></p>
            <p class="mb-0"><strong>E-posta:</strong> <?= e($emailPublic) ?></p>
        </div>
        <div class="card card-shadow border-0 p-2">
            <div class="ratio ratio-16x9">
                <iframe src="<?= e(get_setting('contact_map_url', 'https://www.google.com/maps')) ?>" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/layout/footer.php'; ?>