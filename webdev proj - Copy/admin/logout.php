<?php
require_once __DIR__ . '/../includes/functions.php';
session_boot();
$_SESSION = [];
session_destroy();
header('Location: ' . APP_URL . '/login.php');
exit();