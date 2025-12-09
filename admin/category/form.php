<?php
require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../../app/csrf.php';
require_once __DIR__ . '/../../core/CategoryRepository.php';

global $db;
$categoryRepo = new CategoryRepository($db);

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$row = ['id' => 0, 'name' => '', 'sort_order' => 0];

if ($id) {
    $existing = $categoryRepo->find($id);
    if ($existing) {
        $row = $existing;
    }
}
?>

<div class="card card-shadow border-0 p-4">
    <h1 class="h5 mb-3"><?= $id ? 'Kategori Düzenle' : 'Yeni Kategori' ?></h1>

    <form method="post" action="actions/save.php">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">

        <div class="mb-3">
            <label class="form-label">Ad</label>
            <input type="text" class="form-control" name="name" value="<?= e($row['name']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Sıra</label>
            <input type="number" class="form-control" name="sort_order" value="<?= e($row['sort_order']) ?>">
        </div>

        <button type="submit" class="btn btn-primary">Kaydet</button>
    </form>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
