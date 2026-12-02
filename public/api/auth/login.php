<?php

declare(strict_types=1);

require_once __DIR__ . "/../../../src/config/session.php";  
require_once __DIR__ . "/../../../src/config/db.php";
require_once __DIR__ . "/../../../src/models/user.php";
require_once __DIR__ . "/../../../src/models/login_attempt.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: /");
    exit();
}

// CSRF TOKEN KONTROLÜ
if (
    empty($_SESSION["csrf_token"]) ||
    !isset($_POST["csrf_token"]) ||
    !is_string($_POST["csrf_token"]) ||
    !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
) {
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

if (is_login_blocked($pdo, $ip_address, $username)) {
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
    if ($username !== '') {
        record_failed_login($pdo, $ip_address, $username);
    }
    $_SESSION["errors_login"] = $errors;
    header("Location: /login");
    exit();
}

// Giriş başarılı, brute-force sayaçlarını sıfırla
clear_login_attempts($pdo, $ip_address, $username);

// Session Fixation saldırısını önleme
session_regenerate_id(true);

// Kullanıcı bilgilerini oturuma kaydet
$_SESSION["user_id"] = (int) $result["id"];
$_SESSION["user_name"] = $result["username"];
$_SESSION["isadmin"] = (int) $result["isadmin"];
$_SESSION["user_ip"] = $ip_address;
$_SESSION["user_agent"] = $_SERVER["HTTP_USER_AGENT"] ?? "";
$_SESSION["last_regeneration"] = time();

// CSRF token güncelle (Güvenlik için yeni bir CSRF token oluştur)
$_SESSION["csrf_token"] = bin2hex(random_bytes(32));

header("Location: " . ($_SESSION["isadmin"] ? "/admin" : "/orders"));
exit();

?>
