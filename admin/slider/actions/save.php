<?php
require_once __DIR__ . '/../../../app/auth.php';
require_login();
require_once __DIR__ . '/../../../app/csrf.php';
require_once __DIR__ . '/../../../app/functions.php';
require_once __DIR__ . '/../../../core/SliderRepository.php';

verify_csrf();

global $db;
$sliderRepo = new SliderRepository($db);

$id = (int)($_POST['id'] ?? 0);
$title = trim($_POST['title'] ?? '');
$subtitle = trim($_POST['subtitle'] ?? '');
$button_text = trim($_POST['button_text'] ?? '');
$button_url = trim($_POST['button_url'] ?? '');
$sort_order = (int)($_POST['sort_order'] ?? 0);
$is_active = isset($_POST['is_active']) ? 1 : 0;

$data = [
    'title' => $title,
    'subtitle' => $subtitle,
    'button_text' => $button_text,
    'button_url' => $button_url,
    'sort_order' => $sort_order,
    'is_active' => $is_active,
];

try {
    if ($id) {
        $sliderRepo->update($id, $data, $_FILES['image'] ?? null);
    } else {
        $sliderRepo->create($data, $_FILES['image'] ?? null);
    }
} catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();
}

redirect('../list.php');
