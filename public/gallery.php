<?php
require_once __DIR__ . '/../app/functions.php';
require_once __DIR__ . '/../core/GalleryRepository.php';

$page_title = 'Galeri | ' . get_setting('site_name', 'Şirket Adı');
$meta_description = 'Projelerimizden ve çalışmalarımızdan kareler.';

require_once __DIR__ . '/layout/header.php';

global $db;
$galleryRepo = new GalleryRepository($db);

$images = $galleryRepo->getActiveGallery();
?>

<div class="card card-shadow border-0 p-4 mb-4">
    <h1 class="h3 mb-3">Galeri</h1>
    <p class="text-muted mb-0">Tamamlanan projelerimizden bazılarını inceleyin.</p>
</div>

<div class="row g-3">
    <?php if (empty($images)): ?>
        <div class="col-12">
            <div class="card card-shadow border-0 p-3">
                <p class="mb-0 text-muted">Henüz galeri görseli eklenmemiş.</p>
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($images as $img): ?>
            <div class="col-md-3 col-sm-6">
                <div class="gallery-thumb card-shadow">
                    <img src="<?= uploads_url('gallery/' . e($img['image'])) ?>" alt="<?= e($img['title']) ?>">
                </div>
                <p class="small mt-1 mb-0"><?= e($img['title']) ?></p>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/layout/footer.php'; ?>