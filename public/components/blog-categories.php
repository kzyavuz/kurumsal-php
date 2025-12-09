<?php

global $db;
$categoryRepo = new CategoryRepository($db);


$categories = $categoryRepo->getOrdered();
?>

<div class="col-lg-4">
    <div class="card card-shadow border-0 p-3 mb-3">
        <h2 class="h6 mb-3">Kategoriler</h2>
        <?php if (empty($categories)): ?>
            <p class="text-muted mb-0">Kategori bulunamadı.</p>
        <?php else: ?>
            <ul class="list-unstyled mb-0">
                <li class="mb-1">
                    <a href="<?= route('blog-list.php') ?>">Tümü</a>
                </li>
                <?php foreach ($categories as $cat): ?>
                    <li class="mb-1">
                        <a href="<?= route('blog-list.php', ['category_id' => (int)$cat['id']]) ?>">
                            <?= e($cat['name']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</div>