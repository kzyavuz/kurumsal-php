<?php
require_once __DIR__ . '/../../../app/auth.php';
require_login();
require_once __DIR__ . '/../../../app/functions.php';
require_once __DIR__ . '/../../../core/GalleryRepository.php';

global $db;
$galleryRepo = new GalleryRepository($db);

$id = (int)($_GET['id'] ?? 0);

if ($id) {
    $galleryRepo->delete($id);
}

redirect('../list.php');
