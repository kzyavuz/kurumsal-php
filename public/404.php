<?php
require_once __DIR__ . "/../app/functions.php";
    
$page_title = '404 - Sayfa Bulunamadı | ' . get_setting('site_name', 'Şirket Adı');
$meta_description = 'Aradığınız sayfa bulunamadı.';

require_once __DIR__ . '/layout/header.php';
?>

    <h1>404 - Sayfa Bulunamadı</h1>
    <p>Üzgünüz, aradığınız sayfa mevcut değil.</p>
    <a href="<?= route('ana-sayfa') ?>">Ana Sayfaya Dön</a>

<?php require_once __DIR__ . '/layout/footer.php'; ?>
