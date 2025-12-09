<?php
require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../../app/functions.php';
require_once __DIR__ . '/../../core/ServiceRepository.php';
require_once __DIR__ . '/../../core/BlogRepository.php';
require_once __DIR__ . '/../../core/GalleryRepository.php';
require_once __DIR__ . '/../../core/ContactRepository.php';
require_once __DIR__ . '/../../core/SliderRepository.php';
global $db;

$serviceRepo = new ServiceRepository($db);
$blogRepo = new BlogRepository($db);
$galleryRepo = new GalleryRepository($db);
$contactRepo = new ContactRepository($db);
$sliderRepo = new SliderRepository($db);

$counts = [
    'services' => $serviceRepo->count(),
    'blog' => $blogRepo->count(),
    'gallery' => $galleryRepo->count(),
    'contact' => $contactRepo->count(),
    'sliders' => $sliderRepo->count(),
];
?>

<div class="row g-3">
    <div class="col-md-3">
        <div class="card card-shadow border-0 p-3">
            <h2 class="h6">Hizmetler</h2>
            <p class="display-6 mb-0"><?= $counts['services'] ?></p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-shadow border-0 p-3">
            <h2 class="h6">Blog Yazıları</h2>
            <p class="display-6 mb-0"><?= $counts['blog'] ?></p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-shadow border-0 p-3">
            <h2 class="h6">Galeri Görselleri</h2>
            <p class="display-6 mb-0"><?= $counts['gallery'] ?></p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-shadow border-0 p-3">
            <h2 class="h6">İletişim Mesajları</h2>
            <p class="display-6 mb-0"><?= $counts['contact'] ?></p>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
