<?php
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.cookie_samesite', 'Lax');
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        ini_set('session.cookie_secure', 1);
    }
    session_start();
}

if (isset($_GET['lang']) && in_array($_GET['lang'], ['ur', 'en'])) {
    $_SESSION['lang'] = $_GET['lang'];
}

if (isset($_SERVER['RAILWAY_MYSQL_URL'])) {
    $url = parse_url($_SERVER['RAILWAY_MYSQL_URL']);
    define('DB_HOST', $url['host']);
    define('DB_USER', $url['user']);
    define('DB_PASS', $url['pass']);
    define('DB_NAME', ltrim($url['path'], '/'));
    define('BASE_URL', 'https://' . $_SERVER['RAILWAY_PUBLIC_DOMAIN']);
} else {
    define('DB_HOST', 'localhost');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    define('DB_NAME', 'earning_website');
    define('BASE_URL', 'http://localhost/earning-website');
}

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    error_log("DB Connection failed: " . $conn->connect_error);
    die("System error. Please try again later.");
}
$conn->set_charset("utf8mb4");

define('SIGNUP_BONUS', 15);
define('MIN_WITHDRAWAL', 150);
define('REFERRAL_COMMISSION', 30);
