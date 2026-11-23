<?php

declare(strict_types=1);

require_once __DIR__ . "/../../includes/config_session.inc.php";  
require_once __DIR__ . "/../../includes/dbh.inc.php";
require_once __DIR__ . "/../../includes/models/user.php";
require_once __DIR__ . "/../../includes/models/login_attempt.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: /");
    exit();
}

// CSRF TOKEN KONTROLÜ
if (!isset($_POST["csrf_token"]) || !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])) {
    http_response_code(403);
    header("Refresh: 3; URL=/login");
    readfile(__DIR__ . "/../../errors/csrf.html");
    exit;
}

// Kullanıcı giriş bilgilerini temizle
$username = trim($_POST["username"] ?? '');
$password = $_POST["password"] ?? '';

// ERROR HANDLERS
$errors = [];
$ip_address = $_SERVER["REMOTE_ADDR"];

purge_old_login_attempts($pdo);

if (is_login_blocked($pdo, $ip_address)) {
    $_SESSION["errors_login"] = ["login_error" => "Çok fazla başarısız giriş denemesi. Lütfen " . LOGIN_WINDOW_MINUTES . " dakika sonra tekrar deneyin."];
    header("Location: /login");
    exit();
}

if (empty($username) || empty($password)) {
    $errors["login_error"] = "Kullanıcı adı veya şifre hatalı.";
} else {
    $result = get_user($pdo, $username);

    if (!$result || !password_verify($password, $result["password"])) {
        $errors["login_error"] = "Kullanıcı adı veya şifre hatalı.";
    }
}

// Eğer hata varsa, oturuma kaydet ve geri yönlendir
if ($errors) {
    record_failed_login($pdo, $ip_address, $username);
    $_SESSION["errors_login"] = $errors;
    header("Location: /login");
    exit();
}

// Giriş başarılı, brute-force sayaçlarını sıfırla
clear_login_attempts($pdo, $ip_address);

// Session Fixation saldırısını önleme
session_regenerate_id(true);

// Kullanıcı bilgilerini oturuma kaydet
$_SESSION["user_id"] = (int) $result["id"];
$_SESSION["user_name"] = htmlspecialchars($result["username"], ENT_QUOTES, 'UTF-8');
$_SESSION["isadmin"] = (int) $result["isadmin"];
$_SESSION["last_regeneration"] = time();

// CSRF token güncelle (Güvenlik için yeni bir CSRF token oluştur)
$_SESSION["csrf_token"] = bin2hex(random_bytes(32));

header("Location: " . ($_SESSION["isadmin"] ? "/admin" : "/orders"));
exit();

?>
