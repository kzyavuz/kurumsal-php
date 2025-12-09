<?php
require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../../app/functions.php';
require_once __DIR__ . '/../../core/SliderRepository.php';

global $db;
$sliderRepo = new SliderRepository($db);
$rows = $sliderRepo->getOrdered();
?>

<div class="card card-shadow border-0 p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h5 mb-0">Slider</h1>
        <a href="form.php" class="btn btn-sm btn-primary">Yeni Slayt Ekle</a>
    </div>

    <table class="table table-sm align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>Başlık</th>
                <th>Fotoğraf</th>
                <th>Aktif</th>
                <th>Sıra</th>
                <th>İşlemler</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($rows)): ?>
                <tr><td colspan="5">Kayıt bulunamadı.</td></tr>
            <?php else: ?>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><?= e($row['id']) ?></td>
                        <td><?= e($row['title']) ?></td>
                        <td><img src="<?= uploads_url('slider/' . e($row['image'])) ?>" alt="Fotoğraf" style="max-width: 100px; max-height: 50px; object-fit: cover;"></td>
                        <td><?= $row['is_active'] ? 'Evet' : 'Hayır' ?></td>
                        <td><?= e($row['sort_order']) ?></td>
                        <td>
                            <a href="form.php?id=<?= (int)$row['id'] ?>" class="btn btn-sm btn-secondary">Düzenle</a>
                            <a href="actions/delete.php?id=<?= (int)$row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Silinsin mi?');">Sil</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
