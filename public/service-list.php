<?php
require_once __DIR__ . '/../app/functions.php';
require_once __DIR__ . '/../core/ServiceRepository.php';

$page_title = 'Hizmetlerimiz | ' . get_setting('site_name', 'Şirket Adı');
$meta_description = 'Sunduğumuz tüm hizmetleri inceleyin.';

require_once __DIR__ . '/layout/header.php';

global $db;
$serviceRepo = new ServiceRepository($db);

$services = $serviceRepo->getActiveServices();
?>

<div class="card card-shadow border-0 p-4 mb-4">
    <h1 class="h3 mb-3">Hizmetlerimiz</h1>
    <p class="text-muted mb-0">İhtiyaçlarınıza yönelik çözümler sunuyoruz.</p>
</div>

<div class="row g-3">
    <?php if (empty($services)): ?>
        <div class="col-12">
            <div class="card card-shadow border-0 p-3">
                <p class="mb-0 text-muted">Henüz hizmet eklenmemiş.</p>
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($services as $srv): ?>
            <div class="col-md-4">
                <div class="card card-shadow border-0 h-100 p-3">
                    <div class="service-icon mb-2">
                        <span class="text-primary">
                            <i class="bi bi-briefcase"></i>
                        </span>
                    </div>
                    <h2 class="h6 mb-2"><?= e($srv['title']) ?></h2>
                    <p class="text-muted small mb-3"><?= e($srv['short_description']) ?></p>
                    <a href="<?= route('service-details.php', ['id' => $srv['id']]) ?>" class="small">
                        Detayları gör
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/layout/footer.php'; ?>