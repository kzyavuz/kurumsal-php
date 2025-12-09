<?php
require_once __DIR__ . '/../../../app/auth.php';
require_login();
require_once __DIR__ . '/../../../app/functions.php';
require_once __DIR__ . '/../../../core/BlogRepository.php';

global $db;
$blogRepo = new BlogRepository($db);

$id = (int)($_GET['id'] ?? 0);

if ($id) {
    try {
        $blogRepo->delete($id);
        $_SESSION['success'] = 'Blog yazısı silindi.';
    } catch (Exception $e) {
        $_SESSION['error'] = 'Silme başarısız: ' . $e->getMessage();
    }
}

redirect('../list.php');
