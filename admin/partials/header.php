<?php
require_once __DIR__ . '/../../app/auth.php';
require_login();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Yönetim Paneli</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="<?= public_url('assets/lib/bootstrap/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= public_url('assets/lib/bootstrap/css/bootstrap-icons.min.css') ?>">
    <link rel="stylesheet" href="<?= public_url('assets/style.min.css') ?>">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container-fluid">
        <a class="navbar-brand" href="<?= route('ana-sayfa') ?>" target="_blank">Kurumsal Site</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="adminMenu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="../dashboard/index.php">Özet</a></li>
                <li class="nav-item"><a class="nav-link" href="../settings/index.php">Ayarlar</a></li>
                <li class="nav-item"><a class="nav-link" href="../about/index.php">Hakkımızda</a></li>
                <li class="nav-item"><a class="nav-link" href="../slider/list.php">Slider</a></li>
                <li class="nav-item"><a class="nav-link" href="../service/list.php">Hizmetler</a></li>
                <li class="nav-item"><a class="nav-link" href="../gallery/list.php">Galeri</a></li>
                <li class="nav-item"><a class="nav-link" href="../category/list.php">Blog Kategorileri</a></li>
                <li class="nav-item"><a class="nav-link" href="../blog/list.php">Blog Yazıları</a></li>
                <li class="nav-item"><a class="nav-link" href="../contact/list.php">İletişim Mesajları</a></li>
            </ul>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="../profile/index.php">Profil</a></li>
                <li class="nav-item"><a class="nav-link" href="../auth/actions/logout.php">Çıkış</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mb-4">
