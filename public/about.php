<?php
require_once __DIR__ . "/../app/functions.php";
require_once __DIR__ . '/../core/AboutRepository.php';

$page_title = 'Hakkımızda | ' . get_setting('site_name', 'Şirket Adı');
$meta_description = 'Şirketinizin hikayesi, vizyonu ve değerleri.';

require_once __DIR__ . '/layout/header.php';

global $db;
$aboutRepo = new AboutRepository($db);

$about = $aboutRepo->getFirstRecord();
?>

<div class="card card-shadow border-0 p-4">
    <h1 class="h3 mb-3"><?= e($about['title'] ?? 'Hakkımızda') ?></h1>
    <img src="<?= uploads_url('about/' . e($about['image'])) ?>" alt="Hakkımızda" class="img-fluid mb-4">
    <p class="text-muted">
        <?= nl2br(e($about['content'])) ?>
    </p>
</div>

<?php require_once __DIR__ . '/layout/footer.php'; ?>
