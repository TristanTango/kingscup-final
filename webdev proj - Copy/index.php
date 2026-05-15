<?php
require_once __DIR__ . '/includes/functions.php';
session_boot();

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: " . APP_URL . "/admin/dashboard.php");
        exit();
    } else {
        header("Location: " . APP_URL . "/customer/index.php");
        exit();
    }
} else {
    header("Location: " . APP_URL . "/customer/login.php");
    exit();
}