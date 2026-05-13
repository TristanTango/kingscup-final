<?php
require_once __DIR__ . '/includes/functions.php';
session_boot();
session_unset();
session_destroy();
header("Location: " . APP_URL . "/login.php");
exit();