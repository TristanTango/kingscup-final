<?php
date_default_timezone_set('Asia/Manila');

// ── Database Configuration ──────────────────────────────────
define('DB_HOST', 'localhost');
define('DB_NAME', 'kingscup_laravel');
define('DB_USER', 'root');
define('DB_PASS', 'your_db_password_here');
define('DB_CHARSET', 'utf8mb4');

// ── Application Settings ────────────────────────────────────
define('APP_NAME',  "King's Cup");
define('APP_URL', 'http://localhost/Final%20Project%20webdev/webdev%20proj%20-%20Copy');
define('APP_ENV',   'production');

// ── File Paths ──────────────────────────────────────────────
define('ROOT_PATH',     dirname(__DIR__));
define('INCLUDES_PATH', __DIR__);
define('ASSETS_URL',    APP_URL);

// ── Session ─────────────────────────────────────────────────
define('SESSION_NAME', 'kingscup_sess');

// ── Currency ────────────────────────────────────────────────
define('CURRENCY_SYMBOL', '₱');

// ── Error Reporting ─────────────────────────────────────────
if (APP_ENV === 'development') {
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    error_reporting(0);
}

// ── PDO Database Connection ─────────────────────────────────
function get_db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s;port=3306', DB_HOST, DB_NAME, DB_CHARSET);
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
            $pdo->exec("SET time_zone = '+08:00'");
        } catch (PDOException $e) {
            die('Database connection failed: ' . $e->getMessage());
        }
    }
    return $pdo;
}

// ── MySQLi Connection ───────────────────────────────────────
function get_mysqli(): mysqli {
    static $mysqli = null;
    if ($mysqli === null) {
        $mysqli = @mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME, 3306);
        if (!$mysqli) {
            die('MySQL connection failed: ' . mysqli_connect_error());
        }
        mysqli_set_charset($mysqli, DB_CHARSET);
    }
    return $mysqli;
}

$conn = get_mysqli();

if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_start();
}

// ── Mail Configuration ──────────────────────────────────────
define('MAIL_HOST',         'smtp.gmail.com');
define('MAIL_PORT',         587);
define('MAIL_USERNAME',     'your_email@gmail.com');
define('MAIL_PASSWORD',     'your_app_password_here');
define('MAIL_FROM_ADDRESS', 'your_email@gmail.com');
define('MAIL_FROM_NAME',    APP_NAME);