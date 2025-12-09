<?php
require_once __DIR__ . '/../app/functions.php';
require_once __DIR__ . '/../core/BlogRepository.php';
require_once __DIR__ . '/../core/CategoryRepository.php';

global $db;
$blogRepo = new BlogRepository($db);

$page_title = 'Blog | ' . get_setting('site_name', 'Şirket Adı');
$meta_description = 'Güncel yazılar ve duyurular.';

require_once __DIR__ . '/layout/header.php';

$posts = [];
if (!empty($_GET['category_id'])) {
    $cid = (int) $_GET['category_id'];
    $posts = $blogRepo->getBlogByCategory($cid, 'b.created_at DESC');
} else {
    $posts = $blogRepo->getBlogWithCategories('b.created_at DESC');
}
?>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card card-shadow border-0 p-3">
            <h2 class="h6 mb-3">Tüm Yazılar</h2>
            <?php if (empty($posts)): ?>
                <p class="text-muted mb-0">Henüz blog yazısı eklenmemiş.</p>
            <?php else: ?>
                <ul class="list-unstyled mb-0">
                    <?php foreach ($posts as $item): ?>
                        <div class="card" style="width: 18rem;">
                            <?php if (!empty($item['image'])): ?>
                                <img src="<?= uploads_url('blog/' . e($item['image'])) ?>" class="card-img-top" alt="<?= e($item['title']) ?>">
                            <?php endif; ?>
                            <div class="card-body">
                                <h5 class="card-title"><?= e($item['title']) ?></h5>
                                <p class="card-text"><?= e(mb_strimwidth(strip_tags($item['content']), 0, 100, '...')) ?></p>
                                <a href="<?= base_url('blog/' . (int)$item['id']) ?>" class="btn btn-primary">Go somewhere</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
    <?php
    require_once __DIR__ . '/components/blog-categories.php';
    ?>
</div>

<?php require_once __DIR__ . '/layout/footer.php'; ?>