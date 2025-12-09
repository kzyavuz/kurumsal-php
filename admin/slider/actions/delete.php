<?php
require_once __DIR__ . '/../../../app/auth.php';
require_login();
require_once __DIR__ . '/../../../app/functions.php';
require_once __DIR__ . '/../../../core/SliderRepository.php';

global $db;
$sliderRepo = new SliderRepository($db);

$id = (int)($_GET['id'] ?? 0);

if ($id) {
    $sliderRepo->delete($id);
}

redirect('../list.php');
