<?php
require_once __DIR__ . '/../../../app/auth.php';
require_login();
require_once __DIR__ . '/../../../app/functions.php';
require_once __DIR__ . '/../../../core/ServiceRepository.php';

global $db;
$serviceRepo = new ServiceRepository($db);

$id = (int)($_GET['id'] ?? 0);

if ($id) {
    $serviceRepo->delete($id);
}

redirect('../list.php');
