<?php
require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../../app/csrf.php';
require_once __DIR__ . '/../../core/ServiceRepository.php';

global $db;
$serviceRepo = new ServiceRepository($db);

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$row = ['id' => 0, 'title' => '', 'short_description' => '', 'description' => '',  'image' => '', 'sort_order' => 0, 'is_active' => 1];

if ($id) {
    $existing = $serviceRepo->find($id);
    if ($existing) {
        $row = $existing;
    }
}
?>

<div class="card card-shadow border-0 p-4">
    <h1 class="h5 mb-3"><?= $id ? 'Hizmet Düzenle' : 'Yeni Hizmet' ?></h1>

    <form method="post" action="actions/save.php" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">

        <div class="mb-3">
            <label class="form-label">Başlık</label>
            <input type="text" class="form-control" name="title" value="<?= e($row['title']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Kısa Açıklama</label>
            <input type="text" class="form-control" name="short_description" value="<?= e($row['short_description']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Detaylı Açıklama</label>
            <textarea class="form-control" name="description" rows="8"><?= e($row['description']) ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Görseli</label>
            <?php if ($row['image']): ?>
                <div class="mb-2">
                    <img src="<?= uploads_url('services/' . e($row['image'])) ?>" style="max-width:200px">
                </div>
            <?php endif; ?>
            <input type="file" class="form-control" name="image">
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Sıra</label>
                <input type="number" class="form-control" name="sort_order" value="<?= e($row['sort_order']) ?>">
            </div>
            <div class="col-md-4 mb-3 form-check mt-4">
                <input class="form-check-input" type="checkbox" name="is_active" value="1" <?= $row['is_active'] ? 'checked' : '' ?>>
                <label class="form-check-label">Aktif</label>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Kaydet</button>
    </form>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>