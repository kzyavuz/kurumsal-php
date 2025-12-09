<?php
require_once __DIR__ . '/../../app/functions.php';

$page_title = $page_title ?? get_setting('site_title', 'Kurumsal Web Sitesi');
$meta_description = $meta_description ?? get_setting('meta_description', 'Kurumsal web siteniz için modern çözüm.');
$site_name = get_setting('site_name', 'Şirket Adı');
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title><?= e($page_title) ?></title>
    <meta name="description" content="<?= e($meta_description) ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="<?= public_url('assets/lib/bootstrap/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= public_url('assets/lib/bootstrap/css/bootstrap-icons.min.css') ?>">
    <link rel="stylesheet" href="<?= public_url('assets/style.min.css') ?>">
</head>
<body>
<header class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="<?= route('logo') ?>"><?= e($site_name) ?></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainMenu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="<?= route('index.php') ?>">Ana Sayfa</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= route('about.php') ?>">Hakkımızda</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= route('service-list.php') ?>">Hizmetler</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= route('gallery.php') ?>">Galeri</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= route('blog-list.php') ?>">Blog</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= route('contact.php') ?>">İletişim</a></li>
            </ul>
        </div>
    </div>
</header>

<main class="container my-4">
