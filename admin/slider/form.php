<?php
require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../../app/csrf.php';
require_once __DIR__ . '/../../core/SliderRepository.php';

global $db;
$sliderRepo = new SliderRepository($db);

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$row = ['id' => 0, 'title' => '', 'subtitle' => '', 'image' => '', 'button_text' => '', 'button_url' => '', 'sort_order' => 0, 'is_active' => 1];

if ($id) {
    $existing = $sliderRepo->find($id);
    if ($existing) {
        $row = $existing;
    }
}
?>

<div class="card card-shadow border-0 p-4">
    <h1 class="h5 mb-3"><?= $id ? 'Slayt Düzenle' : 'Yeni Slayt' ?></h1>

    <form method="post" action="actions/save.php" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">

        <div class="mb-3">
            <label class="form-label">Başlık</label>
            <input type="text" class="form-control" name="title" value="<?= e($row['title']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Alt Başlık</label>
            <input type="text" class="form-control" name="subtitle" value="<?= e($row['subtitle']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Görsel (1920x1080 önerilir)</label>
            <?php if ($row['image']): ?>
                <div class="mb-2">
                    <img src="<?= uploads_url('slider/' . e($row['image'])) ?>" style="max-width:200px" alt="">
                </div>
            <?php endif; ?>
            <input type="file" class="form-control" name="image">
        </div>
        <div class="mb-3">
            <label class="form-label">Buton Metni</label>
            <input type="text" class="form-control" name="button_text" value="<?= e($row['button_text']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Buton Linki</label>
            <input type="text" class="form-control" name="button_url" value="<?= e($row['button_url']) ?>">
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
