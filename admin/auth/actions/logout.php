<?php
require_once __DIR__ . '/../../../app/auth.php';

logout();
redirect('../../auth/login.php');
