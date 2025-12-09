<?php
require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../../core/ContactRepository.php';

global $db;
$contactRepo = new ContactRepository($db);
$rows = $contactRepo->all('created_at DESC');
?>

<div class="card card-shadow border-0 p-4">
    <h1 class="h5 mb-3">İletişim Mesajları</h1>

    <table class="table table-sm align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>Ad</th>
                <th>E-posta</th>
                <th>Tarih</th>
                <th>Durum</th>
                <th>Mesaj</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($rows)): ?>
                <tr><td colspan="6">Mesaj bulunamadı.</td></tr>
            <?php else: ?>
                <?php foreach ($rows as $row): ?>
                    <tr class="<?= $row['is_read'] ? '' : 'table-warning' ?>">
                        <td><?= e($row['id']) ?></td>
                        <td><?= e($row['name']) ?></td>
                        <td><?= e($row['email']) ?></td>
                        <td><?= e($row['created_at']) ?></td>
                        <td>
                            <?php if ($row['is_read']): ?>
                                Okundu
                            <?php else: ?>
                                <a href="actions/mark_read.php?id=<?= (int)$row['id'] ?>" class="btn btn-sm btn-outline-secondary">Okundu İşaretle</a>
                            <?php endif; ?>
                        </td>
                        <td><?= nl2br(e($row['message'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
