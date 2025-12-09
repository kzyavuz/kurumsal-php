<?php
require_once __DIR__ . '/../app/functions.php';
require_once __DIR__ . '/../core/ServiceRepository.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

global $db;
$serviceRepo = new ServiceRepository($db);

$service = null;
if ($id) {
    $service = $serviceRepo->getActiveRecord($id);
}

if (!$service) {
    http_response_code(404);
    $page_title = 'Hizmet bulunamadı';
    $meta_description = 'Aradığınız hizmet bulunamadı.';
} else {
    $page_title = e($service['title']) . ' | ' . get_setting('site_name', 'Şirket Adı');
    $meta_description = e(mb_strimwidth($service['short_description'], 0, 150, '...'));
}

require_once __DIR__ . '/layout/header.php';
?>

<div class="card card-shadow border-0 p-4">
    <?php if (!$service): ?>
        <h1 class="h4 mb-2">Hizmet bulunamadı</h1>
        <p class="text-muted mb-0">Görüntülemeye çalıştığınız hizmet mevcut değil.</p>
    <?php else: ?>
        <h1 class="h3 mb-3"><?= e($service['title']) ?></h1>
        <p class="text-muted mb-3"><?= e($service['short_description']) ?></p>
        <div><?= nl2br(e($service['description'])) ?></div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/layout/footer.php'; ?>
