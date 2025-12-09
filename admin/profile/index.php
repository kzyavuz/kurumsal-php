<?php
require_once __DIR__ . '/../partials/header.php';

$email = $_SESSION['admin']['email'] ?? '';
?>

<div class="card card-shadow border-0 p-4">
    <h1 class="h5 mb-3">Profil</h1>
    <p class="mb-2"><strong>E-posta:</strong> <?= e($email) ?></p>
    <p class="text-muted mb-0 small">Admin bilgileri config.php dosyasından yönetilmektedir.</p>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
