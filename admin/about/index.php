<?php
require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../../app/csrf.php';
require_once __DIR__ . '/../../core/AboutRepository.php';

global $db;
$aboutRepo = new AboutRepository($db);
$message = null;

$about = $aboutRepo->getFirstRecord() ?? ['id' => 0, 'title' => '', 'content' => '', 'image' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $data = [
        'title' => trim($_POST['title'] ?? ''),
        'content' => trim($_POST['content'] ?? ''),
    ];

    if ($about['id']) {
        // Güncelle
        $aboutRepo->update($about['id'], $data, $_FILES['image'] ?? null);
        $message = "Hakkımızda içeriği güncellendi.";
    } else {
        // Oluştur
        $aboutRepo->create($data, $_FILES['image'] ?? null);
        $message = "Hakkımızda içeriği oluşturuldu.";
    }

    $about = $aboutRepo->getFirstRecord() ?? $about;
}
?>

<div class="card card-shadow border-0 p-4">
    <h1 class="h5 mb-3">Hakkımızda İçeriği</h1>

    <?php if ($message): ?>
        <div class="alert alert-success"><?= e($message) ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="mb-3">
            <label class="form-label">Başlık</label>
            <input type="text" class="form-control" name="title" value="<?= e($about['title']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Metin</label>
            <textarea class="form-control" name="content" rows="8"><?= e($about['content']) ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Görsel</label>
            <?php if (!empty($about['image'])): ?>
                <div class="mb-2">
                    <img src="<?= uploads_url('about/' . e($about['image'])) ?>" style="max-width:200px; border-radius:6px;">
                </div>
            <?php endif; ?>

            <input type="file" class="form-control" name="image">
        </div>

        <button type="submit" class="btn btn-primary">Kaydet</button>
    </form>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
