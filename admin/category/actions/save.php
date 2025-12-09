<?php
require_once __DIR__ . '/../../../app/auth.php';
require_login();
require_once __DIR__ . '/../../../app/csrf.php';
require_once __DIR__ . '/../../../app/functions.php';
require_once __DIR__ . '/../../../core/CategoryRepository.php';

verify_csrf();
global $db;

$categoryRepo = new CategoryRepository($db);

$id = (int)($_POST['id'] ?? 0);
$name = trim($_POST['name'] ?? '');
$sort_order = (int)($_POST['sort_order'] ?? 0);

$data = [
    'name' => $name,
    'sort_order' => $sort_order,
];

if ($id) {
    $categoryRepo->update($id, $data);
} else {
    $categoryRepo->create($data);
}

redirect('../list.php');
