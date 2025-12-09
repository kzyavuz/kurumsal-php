<?php
require_once __DIR__ . '/../../../app/auth.php';
require_login();
require_once __DIR__ . '/../../../app/csrf.php';
require_once __DIR__ . '/../../../app/functions.php';
require_once __DIR__ . '/../../../core/BlogRepository.php';

verify_csrf();
global $db;

$blogRepo = new BlogRepository($db);

$id = (int)($_POST['id'] ?? 0);
$title = trim($_POST['title'] ?? '');
$category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
$content = trim($_POST['content'] ?? '');

try {
    $data = [
        'title' => $title,
        'category_id' => $category_id,
        'content' => $content,
        'is_active' => 1,
    ];

    if ($id) {
        // Güncelle
        $result = $blogRepo->update($id, $data, $_FILES['image'] ?? null);
        if ($result) {
            $_SESSION['success'] = 'Blog yazısı güncellendi.';
        } else {
            $_SESSION['error'] = 'Güncelleme başarısız oldu.';
        }
    } else {
        // Oluştur
        $id = $blogRepo->create($data, $_FILES['image'] ?? null);
        if ($id) {
            $_SESSION['success'] = 'Blog yazısı oluşturuldu.';
        } else {
            $_SESSION['error'] = 'Oluşturma başarısız oldu.';
        }
    }
} catch (Exception $e) {
    $_SESSION['error'] = 'Hata: ' . $e->getMessage();
}

redirect('../list.php');
