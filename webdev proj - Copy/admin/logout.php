<<<<<<< HEAD
<?php
require_once __DIR__ . '/../includes/functions.php';
session_boot();
$_SESSION = [];
session_destroy();
header('Location: ' . APP_URL . '/login.php');
exit();
=======
<?php
require_once '../includes/config.php';
session_destroy();
header("Location: login.php");
exit();
 
>>>>>>> 95f4f187c8ad2d81ffe20c5012e6523ef6ce9c21
