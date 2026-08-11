<?php
require_once(__DIR__ . '/security.php');
start_secure_session();
include_once(__DIR__ . '/config.php');
if(!isset($_SESSION['aid']) || empty($_SESSION['aid'])) {
    header('location:index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
}
?>
