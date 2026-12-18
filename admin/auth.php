<?php
require_once __DIR__ . '/../inc/db.php';
if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
$base = '../';
