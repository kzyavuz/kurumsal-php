<?php
require_once __DIR__ . '/../../../app/auth.php';
require_login();
require_once __DIR__ . '/../../../app/csrf.php';
require_once __DIR__ . '/../../../app/functions.php';
require_once __DIR__ . '/../../../core/ServiceRepository.php';

verify_csrf();
global $db;

$serviceRepo = new ServiceRepository($db);

$id = (int)($_POST['id'] ?? 0);
$title = trim($_POST['title'] ?? '');
$short = trim($_POST['short_description'] ?? '');
$desc = trim($_POST['description'] ?? '');
$sort_order = (int)($_POST['sort_order'] ?? 0);
$is_active = isset($_POST['is_active']) ? 1 : 0;

$data = [
    'title' => $title,
    'short_description' => $short,
    'description' => $desc,
    'sort_order' => $sort_order,
    'is_active' => $is_active,
];

if ($id) {
    $result = $serviceRepo->update($id, $data, $_FILES['image'] ?? null);
    if ($result) {
        $_SESSION['success'] = 'Hizmet güncellendi.';
    } else {
        $_SESSION['error'] = 'Güncelleme başarısız oldu.';
    }
} else {
    $id = $serviceRepo->create($data, $_FILES['image'] ?? null);
    if ($id) {
        $_SESSION['success'] = 'Hizmet oluşturuldu.';
    } else {
        $_SESSION['error'] = 'Oluşturma başarısız oldu.';
    }
}

redirect('../list.php');
