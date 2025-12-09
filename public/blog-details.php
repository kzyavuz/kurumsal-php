<?php
require_once __DIR__ . '/../app/functions.php';
require_once __DIR__ . '/../core/BlogRepository.php';
require_once __DIR__ . '/../core/CategoryRepository.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

global $db;
$blogRepo = new BlogRepository($db);


$post = null;

if ($id) {
    $post = $blogRepo->findBlogWithCategory($id);
}

$page_title = e($post['title']) . ' | ' . get_setting('site_name', 'Şirket Adı');
$meta_description = e(mb_strimwidth(strip_tags($post['content']), 0, 160, '...'));

require_once __DIR__ . '/layout/header.php';
?>
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card card-shadow border-0 p-4 mb-3">
            <?php if ($post): ?>
                <h1 class="h3 mb-2"><?= e($post['title']) ?></h1>
                <?php if (!empty($post['category_name'])): ?>
                    <div class="badge-soft mb-2"><?= e($post['category_name']) ?></div>
                <?php endif; ?>
                <p class="text-muted small mb-3">
                    <?= e($post['created_at'] ?? '') ?>
                </p>
                <?php if (!empty($post['image'])): ?>
                    <img src="<?= uploads_url('blog/' . e($post['image'])) ?>" class="mb-3 rounded" style="width:100%;max-height:360px;object-fit:cover" alt="<?= e($post['title']) ?>">
                <?php endif; ?>
                <div><?= nl2br(e($post['content'])) ?></div>
            <?php else: ?>
                <p class="text-muted mb-0">Henüz blog yazısı eklenmemiş.</p>
            <?php endif; ?>
        </div>
    </div>
    <?php
    require_once __DIR__ . '/components/blog-categories.php';
    ?>
</div>