<?php
require_once __DIR__ . '/config.php';

$langFile = $_SESSION['lang'] ?? 'en';
$langPath = __DIR__ . "/lang/{$langFile}.php";
if (!file_exists($langPath)) {
    $langPath = __DIR__ . "/lang/ur.php";
}
$lang = [];
require $langPath;

function t($key) {
    global $lang;
    return isset($lang[$key]) ? $lang[$key] : $key;
}

function setLang($langCode) {
    $_SESSION['lang'] = $langCode;
}

function getLang() {
    return $_SESSION['lang'] ?? 'ur';
}

function generateReferralCode($name) {
    $code = strtoupper(substr(preg_replace('/[^a-zA-Z]/', '', $name), 0, 4)) . rand(1000, 9999);
    return $code;
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1;
}

function getCurrentUser() {
    global $conn;
    if (!isLoggedIn()) return null;
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function getUserById($id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function getSetting($key) {
    global $conn;
    $stmt = $conn->prepare("SELECT setting_value FROM site_settings WHERE setting_key = ?");
    $stmt->bind_param("s", $key);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    return $result ? $result['setting_value'] : '';
}

function setSetting($key, $value) {
    global $conn;
    $stmt = $conn->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
    $stmt->bind_param("sss", $key, $value, $value);
    return $stmt->execute();
}

function addTransaction($userId, $type, $amount, $description = '') {
    global $conn;
    $stmt = $conn->prepare("INSERT INTO transactions (user_id, type, amount, description) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isds", $userId, $type, $amount, $description);
    return $stmt->execute();
}

function updateBalance($userId, $amount) {
    global $conn;
    $stmt = $conn->prepare("UPDATE users SET balance = balance + ? WHERE id = ?");
    $stmt->bind_param("di", $amount, $userId);
    return $stmt->execute();
}

function getActivePackage($userId) {
    global $conn;
    $today = date('Y-m-d');
    $stmt = $conn->prepare("SELECT up.*, p.name, p.price, p.daily_earning, p.profit_limit FROM user_packages up JOIN packages p ON up.package_id = p.id WHERE up.user_id = ? AND up.status = 'active' AND up.end_date >= ? ORDER BY up.id DESC LIMIT 1");
    $stmt->bind_param("is", $userId, $today);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function getUserPackages($userId) {
    global $conn;
    $stmt = $conn->prepare("SELECT up.*, p.name, p.price, p.daily_earning FROM user_packages up JOIN packages p ON up.package_id = p.id WHERE up.user_id = ? ORDER BY up.id DESC");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function getReferralCommission($userId) {
    global $conn;
    $stmt = $conn->prepare("SELECT COALESCE(SUM(commission), 0) as total FROM referrals WHERE referrer_id = ? AND has_active_referral = 0 AND commission > 0");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    return $result['total'];
}

function getTotalReferralCommission($userId) {
    global $conn;
    $stmt = $conn->prepare("SELECT COALESCE(SUM(commission), 0) as total FROM referrals WHERE referrer_id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    return $result['total'];
}

function hasActiveReferralForWithdrawal($userId) {
    global $conn;
    $stmt = $conn->prepare("SELECT COUNT(*) as cnt FROM referrals WHERE referrer_id = ? AND has_active_referral = 0 AND commission > 0");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    return $result['cnt'] > 0;
}

function useReferralForWithdrawal($userId) {
    global $conn;
    $stmt = $conn->prepare("UPDATE referrals SET has_active_referral = 1 WHERE referrer_id = ? AND has_active_referral = 0 AND commission > 0 LIMIT 1");
    $stmt->bind_param("i", $userId);
    return $stmt->execute();
}

function getReferrals($userId) {
    global $conn;
    $stmt = $conn->prepare("SELECT r.*, u.name, u.email, p.name as package_name FROM referrals r JOIN users u ON r.referred_id = u.id LEFT JOIN packages p ON r.package_id = p.id WHERE r.referrer_id = ? ORDER BY r.id DESC");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function getTodayQuiz() {
    global $conn;
    $today = date('Y-m-d');
    $stmt = $conn->prepare("SELECT * FROM daily_quiz WHERE quiz_date = ? ORDER BY id DESC LIMIT 1");
    $stmt->bind_param("s", $today);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function hasQuizToday($userId) {
    global $conn;
    $today = date('Y-m-d');
    $stmt = $conn->prepare("SELECT COUNT(*) as cnt FROM quiz_attempts WHERE user_id = ? AND attempt_date = ?");
    $stmt->bind_param("is", $userId, $today);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    return $result['cnt'] > 0;
}

function expirePackages() {
    global $conn;
    $today = date('Y-m-d');
    $stmt = $conn->prepare("UPDATE user_packages SET status = 'expired' WHERE status = 'active' AND end_date < ?");
    $stmt->bind_param("s", $today);
    $stmt->execute();
}

function processDailyEarnings() {
    global $conn;

    expirePackages();

    $today = date('Y-m-d');
    $quiz = getTodayQuiz();
    if (!$quiz) return;

    $stmt = $conn->prepare("SELECT up.*, u.id as uid FROM user_packages up JOIN users u ON up.user_id = u.id WHERE up.status = 'active' AND up.start_date <= ? AND up.end_date >= ? AND u.is_blocked = 0");
    $stmt->bind_param("ss", $today, $today);
    $stmt->execute();
    $activePackages = $stmt->get_result();

    while ($pkg = $activePackages->fetch_assoc()) {
        $userId = $pkg['uid'];
        if (hasQuizToday($userId)) {
            $qStmt = $conn->prepare("SELECT is_correct FROM quiz_attempts WHERE user_id = ? AND attempt_date = ? LIMIT 1");
            $qStmt->bind_param("is", $userId, $today);
            $qStmt->execute();
            $attempt = $qStmt->get_result()->fetch_assoc();
            $earning = $attempt['is_correct'] ? $pkg['daily_earning'] : ($pkg['daily_earning'] * 0.5);
        } else {
            $earning = 0;
        }

        if ($earning > 0) {
            $newTotal = $pkg['total_earned'] + $earning;
            $profitLimit = $pkg['profit_limit'];

            if ($newTotal >= $profitLimit) {
                $uStmt = $conn->prepare("UPDATE user_packages SET total_earned = ?, status = 'completed' WHERE id = ?");
                $uStmt->bind_param("di", $profitLimit, $pkg['id']);
                $uStmt->execute();
                $earning = $profitLimit - $pkg['total_earned'];
            } else {
                $uStmt = $conn->prepare("UPDATE user_packages SET total_earned = ? WHERE id = ?");
                $uStmt->bind_param("di", $newTotal, $pkg['id']);
                $uStmt->execute();
            }

            if ($earning > 0) {
                updateBalance($userId, $earning);
                addTransaction($userId, 'package_earning', $earning, "Daily earning for package {$pkg['name']}");
            }
        }
    }
}

function getPaymentDetails() {
    global $conn;
    $result = $conn->query("SELECT * FROM payment_details WHERE is_active = 1");
    return $result->fetch_all(MYSQLI_ASSOC);
}

function getActivePackages() {
    global $conn;
    return $conn->query("SELECT * FROM packages WHERE is_active = 1 ORDER BY price ASC")->fetch_all(MYSQLI_ASSOC);
}

function getAllPackages() {
    global $conn;
    return $conn->query("SELECT * FROM packages ORDER BY price ASC")->fetch_all(MYSQLI_ASSOC);
}

function getWithdrawals($userId = null) {
    global $conn;
    if ($userId) {
        $stmt = $conn->prepare("SELECT * FROM withdrawals WHERE user_id = ? ORDER BY id DESC");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
    } else {
        $stmt = $conn->prepare("SELECT w.*, u.name, u.email FROM withdrawals w JOIN users u ON w.user_id = u.id ORDER BY w.id DESC");
        $stmt->execute();
    }
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function getTransactions($userId) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM transactions WHERE user_id = ? ORDER BY id DESC LIMIT 50");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function getTodayEarning($userId) {
    global $conn;
    $today = date('Y-m-d');
    $stmt = $conn->prepare("SELECT COALESCE(SUM(amount), 0) as total FROM transactions WHERE user_id = ? AND type = 'package_earning' AND DATE(created_at) = ?");
    $stmt->bind_param("is", $userId, $today);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    return $result['total'];
}

function getFaqList() {
    global $conn;
    return $conn->query("SELECT * FROM chatbot_faq WHERE is_active = 1")->fetch_all(MYSQLI_ASSOC);
}

function sanitize($data) {
    global $conn;
    return $conn->real_escape_string(htmlspecialchars(trim($data)));
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function generateCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrfField() {
    return '<input type="hidden" name="csrf_token" value="' . generateCsrfToken() . '">';
}

function verifyCsrfToken() {
    if (!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
}

function autoGenerateQuiz() {
    global $conn;
    $today = date('Y-m-d');
    $check = $conn->prepare("SELECT id FROM daily_quiz WHERE quiz_date = ? LIMIT 1");
    $check->bind_param("s", $today);
    $check->execute();
    if ($check->get_result()->num_rows > 0) return;

    $operators = ['+', '-', '*'];
    $operator = $operators[array_rand($operators)];
    if ($operator === '*') {
        $a = rand(2, 12);
        $b = rand(2, 12);
    } elseif ($operator === '-') {
        $a = rand(10, 50);
        $b = rand(1, $a);
    } else {
        $a = rand(5, 50);
        $b = rand(5, 50);
    }
    $question = "$a $operator $b = ?";
    if ($operator === '+') { $answer = (string)($a + $b); }
    elseif ($operator === '-') { $answer = (string)($a - $b); }
    else { $answer = (string)($a * $b); }

    $stmt = $conn->prepare("INSERT INTO daily_quiz (question, answer, quiz_date) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $question, $answer, $today);
    $stmt->execute();
}
