<?php
require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../../app/csrf.php';
require_once __DIR__ . '/../../core/SettingsRepository.php';

global $db;
$settingsRepo = new SettingsRepository($db);
$message = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $pairs = [
        'site_name' => trim($_POST['site_name'] ?? ''),
        'site_title' => trim($_POST['site_title'] ?? ''),
        'meta_description' => trim($_POST['meta_description'] ?? ''),
        'footer_text' => trim($_POST['footer_text'] ?? ''),
        'footer_subtext' => trim($_POST['footer_subtext'] ?? ''),
        'hero_title' => trim($_POST['hero_title'] ?? ''),
        'hero_text' => trim($_POST['hero_text'] ?? ''),
        'contact_address' => trim($_POST['contact_address'] ?? ''),
        'contact_phone' => trim($_POST['contact_phone'] ?? ''),
        'contact_email' => trim($_POST['contact_email'] ?? ''),
        'contact_map_url' => trim($_POST['contact_map_url'] ?? ''),
    ];

    $settingsRepo->setSettings($pairs);
    $message = "Ayarlar kaydedildi.";
}

function s($k, $d = '') { return e(get_setting($k, $d)); }
?>

<div class="card card-shadow border-0 p-4">
    <h1 class="h5 mb-3">Site Ayarları</h1>

    <?php if ($message): ?>
        <div class="alert alert-success"><?= e($message) ?></div>
    <?php endif; ?>

    <form method="post">
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Site Adı</label>
                <input type="text" class="form-control" name="site_name" value="<?= s('site_name', 'Şirket Adı') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Site Başlığı (Title)</label>
                <input type="text" class="form-control" name="site_title" value="<?= s('site_title') ?>">
            </div>
            <div class="col-12">
                <label class="form-label">Genel Meta Açıklama</label>
                <textarea class="form-control" name="meta_description" rows="2"><?= s('meta_description') ?></textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label">Footer Metni</label>
                <input type="text" class="form-control" name="footer_text" value="<?= s('footer_text') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Footer Alt Metni</label>
                <input type="text" class="form-control" name="footer_subtext" value="<?= s('footer_subtext') ?>">
            </div>

            <div class="col-md-6">
                <label class="form-label">Hero Başlık</label>
                <input type="text" class="form-control" name="hero_title" value="<?= s('hero_title') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Hero Açıklama</label>
                <input type="text" class="form-control" name="hero_text" value="<?= s('hero_text') ?>">
            </div>

            <div class="col-md-6">
                <label class="form-label">Adres</label>
                <input type="text" class="form-control" name="contact_address" value="<?= s('contact_address') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Telefon</label>
                <input type="text" class="form-control" name="contact_phone" value="<?= s('contact_phone') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">E-posta</label>
                <input type="email" class="form-control" name="contact_email" value="<?= s('contact_email') ?>">
            </div>
            <div class="col-12">
                <label class="form-label">Google Maps URL</label>
                <input type="text" class="form-control" name="contact_map_url" value="<?= s('contact_map_url') ?>">
            </div>
        </div>

        <button type="submit" class="btn btn-primary mt-3">Kaydet</button>
    </form>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
