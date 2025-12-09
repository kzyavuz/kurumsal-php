<?php
require_once __DIR__ . '/../app/functions.php';
require_once __DIR__ . '/../core/SliderRepository.php';
require_once __DIR__ . '/../core/ServiceRepository.php';
require_once __DIR__ . '/../core/BlogRepository.php';
require_once __DIR__ . '/../core/AboutRepository.php';

$page_title = get_setting('home_title', 'Ana Sayfa | ' . get_setting('site_name', 'Şirket Adı'));
$meta_description = get_setting('home_description', 'Şirketiniz için profesyonel çözümler.');

require_once __DIR__ . '/layout/header.php';

global $db;
$sliderRepo = new SliderRepository($db);
$serviceRepo = new ServiceRepository($db);
$blogRepo = new BlogRepository($db);
$aboutRepo = new AboutRepository($db);

// Slider
$sliders = $sliderRepo->getActiveSliders();

// Hizmetler
$services = $serviceRepo->getActiveWithLimit(3, 'sort_order ASC, id ASC');

// Blog
$posts = $blogRepo->getBlogByCategory(null, 'b.created_at DESC', 3);

// Hakkımızda kısa
$about = $aboutRepo->getFirstRecord();
?>

<div class="hero-section mb-4">
    <div class="row align-items-center">
        <div class="col-lg-6 mb-4 mb-lg-0">
            <div class="hero-badge mb-3">
                <span>Kurumsal Web Siteniz</span>
                <span class="badge bg-primary">PHP</span>
            </div>
            <h1 class="display-5 fw-semibold mb-3"><?= e(get_setting('hero_title', 'Dijitalde Güçlü, Gerçekte Güvenilir')) ?></h1>
            <p class="lead mb-4">
                <?= e(get_setting('hero_text', 'Markanızı güçlü bir kurumsal kimlikle dijitale taşıyoruz. Modern, hızlı ve yönetilebilir altyapı.')) ?>
            </p>
            <div class="d-flex gap-2">
                <a href="<?= base_url('iletisim') ?>" class="btn btn-primary btn-lg">Teklif Al</a>
                <a href="<?= base_url('hizmetler') ?>" class="btn btn-outline-light btn-lg">Hizmetlerimiz</a>
            </div>
        </div>
        <div class="col-lg-6">
            <?php if (!empty($sliders)): ?>
                <div id="mainSlider" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <?php foreach ($sliders as $index => $slide): ?>
                            <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                                <?php if (!empty($slide['image'])): ?>
                                    <img src="<?= uploads_url('slider/' . e($slide['image'])) ?>" class="d-block w-100 rounded-4" alt="<?= e($slide['title']) ?>">
                                <?php endif; ?>
                                <div class="carousel-caption text-start">
                                    <h5><?= e($slide['title']) ?></h5>
                                    <p><?= e($slide['subtitle']) ?></p>
                                    <?php if (!empty($slide['button_text']) && !empty($slide['button_url'])): ?>
                                        <a href="<?= e($slide['button_url']) ?>" class="btn btn-sm btn-primary"><?= e($slide['button_text']) ?></a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#mainSlider" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#mainSlider" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                </div>
            <?php else: ?>
                <div class="card card-shadow bg-dark text-light border-0">
                    <div class="card-body">
                        <h4>Hazır Kurumsal Altyapı</h4>
                        <p class="mb-0">Yönetim panelinden slider ekleyerek bu alanı görsel bir vitrini dönüştürebilirsiniz.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-4">
        <div class="card card-shadow border-0 h-100 p-3">
            <h3 class="h5 mb-3">Hakkımızda</h3>
            <p class="text-muted mb-3">
                <?= e(mb_strimwidth($about['content'] ?? 'Şirketiniz hakkında bilgileri buradan yönetebilirsiniz.', 0, 180, '...')) ?>
            </p>
            <a href="<?= base_url('hakkimizda') ?>" class="btn btn-sm btn-outline-primary">Devamını oku</a>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card card-shadow border-0 h-100 p-3">
            <h3 class="h5 mb-3">Hizmetlerimiz</h3>
            <?php if (empty($services)): ?>
                <p class="text-muted">Henüz hizmet eklenmemiş. Yönetim panelinden ekleyebilirsiniz.</p>
            <?php else: ?>
                <ul class="list-unstyled mb-3">
                    <?php foreach ($services as $srv): ?>
                        <li class="mb-2">• <?= e($srv['title']) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
            <a href="<?= base_url('hizmetler') ?>" class="btn btn-sm btn-outline-primary">Tüm hizmetler</a>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card card-shadow border-0 h-100 p-3">
            <h3 class="h5 mb-3">İletişim</h3>
            <p class="text-muted mb-3">
                Telefon, e-posta ve konum bilgilerinizle müşterilerinizin size hızlıca ulaşmasını sağlayın.
            </p>
            <a href="<?= base_url('iletisim') ?>" class="btn btn-sm btn-outline-primary">İletişim sayfası</a>
        </div>
    </div>
</div>

<section class="mb-4">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h2 class="h5 mb-0">Son Blog Yazıları</h2>
        <a href="<?= base_url('blog') ?>" class="btn btn-sm btn-link">Tüm yazılar</a>
    </div>
    <div class="row g-3">
        <?php if (empty($posts)): ?>
            <div class="col-12">
                <div class="card card-shadow border-0 p-3">
                    <p class="mb-0 text-muted">Henüz blog yazısı eklenmemiş.</p>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($posts as $post): ?>
                <div class="col-md-4">
                    <div class="card card-shadow border-0 h-100 p-3">
                        <?php if (!empty($post['image'])): ?>
                            <img src="<?= uploads_url('blog/' . e($post['image'])) ?>" class="mb-2 rounded" style="width:100%;height:160px;object-fit:cover;" alt="<?= e($post['title']) ?>">
                        <?php endif; ?>
                        <h3 class="h6"><?= e($post['title']) ?></h3>
                        <?php if (!empty($post['category_name'])): ?>
                            <div class="badge-soft mb-2"><?= e($post['category_name']) ?></div>
                        <?php endif; ?>
                        <p class="text-muted small mb-2"><?= e(mb_strimwidth(strip_tags($post['content']), 0, 100, '...')) ?></p>
                        <a href="<?= base_url('blog/' . (int)$post['id']) ?>" class="small">Devamını oku</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/layout/footer.php'; ?>
