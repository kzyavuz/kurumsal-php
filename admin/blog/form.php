<?php
require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../../app/csrf.php';
require_once __DIR__ . '/../../core/BlogRepository.php';
require_once __DIR__ . '/../../core/CategoryRepository.php';

global $db;
$blogRepo = new BlogRepository($db);
$categoryRepo = new CategoryRepository($db);

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$row = ['id' => 0, 'category_id' => null, 'title' => '', 'content' => '', 'image' => '', 'created_at' => ''];

if ($id) {
    $existing = $blogRepo->find($id);
    if ($existing) {
        $row = $existing;
    }
}

$categories = $categoryRepo->getOrdered();
?>

<div class="card card-shadow border-0 p-4">
    <h1 class="h5 mb-3"><?= $id ? 'Yazı Düzenle' : 'Yeni Yazı' ?></h1>

    <form method="post" action="actions/save.php" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">

        <div class="mb-3">
            <label class="form-label">Başlık</label>
            <input type="text" class="form-control" name="title" value="<?= e($row['title']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select class="form-select" name="category_id">
                <option value="">Seçiniz</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int)$cat['id'] ?>" <?= $row['category_id'] == $cat['id'] ? 'selected' : '' ?>>
                        <?= e($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">İçerik</label>
            <textarea class="form-control" name="content" rows="10"><?= e($row['content']) ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Kapak Görseli</label>
            <?php if ($row['image']): ?>
                <div class="mb-2">
                    <img src="<?= uploads_url('blog/' . e($row['image'])) ?>" style="max-width:200px">
                </div>
            <?php endif; ?>
            <input type="file" class="form-control" name="image">
        </div>

        <button type="submit" class="btn btn-primary">Kaydet</button>
    </form>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
