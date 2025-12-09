<?php
require_once __DIR__ . '/../../../app/auth.php';
require_login();
require_once __DIR__ . '/../../../app/functions.php';
require_once __DIR__ . '/../../../core/ContactRepository.php';

global $db;
$contactRepo = new ContactRepository($db);

$id = (int)($_GET['id'] ?? 0);

if ($id) {
    $contactRepo->markAsRead($id);
}

redirect('../list.php');
