<?php
require_once __DIR__ . '/../../../app/auth.php';
require_login();
require_once __DIR__ . '/../../../app/csrf.php';
require_once __DIR__ . '/../../../app/functions.php';
require_once __DIR__ . '/../../../core/GalleryRepository.php';

verify_csrf();
global $db;

$galleryRepo = new GalleryRepository($db);
    
$id = (int)($_POST['id'] ?? 0);
$title = trim($_POST['title'] ?? '');
$sort_order = (int)($_POST['sort_order'] ?? 0);
$is_active = isset($_POST['is_active']) ? 1 : 0;

$data = [
    'title' => $title,
    'sort_order' => $sort_order,
    'is_active' => $is_active,
];

try {
    if ($id) {
        $galleryRepo->update($id, $data, $_FILES['image'] ?? null);
    } else {
        if ($_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $galleryRepo->create($data, $_FILES['image']);
        }
    }
} catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();
}

redirect('../list.php');
