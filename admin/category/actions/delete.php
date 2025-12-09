<?php
require_once __DIR__ . '/../../../app/auth.php';
require_login();
require_once __DIR__ . '/../../../app/functions.php';
require_once __DIR__ . '/../../../core/CategoryRepository.php';

global $db;
$categoryRepo = new CategoryRepository($db);

$id = (int)($_GET['id'] ?? 0);

if ($id) {
    $categoryRepo->delete($id);
}

redirect('../list.php');
