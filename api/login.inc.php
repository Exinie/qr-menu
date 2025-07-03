<?php

declare(strict_types=1);

require_once "../includes/config_session.inc.php";  
require_once "../includes/dbh.inc.php";
require_once "../api/login_model.inc.php";
require_once "../api/login_contr.inc.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../index.php");
    exit();
}

// CSRF TOKEN KONTROLÜ
if (!isset($_POST["csrf_token"]) || !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])) {
    echo htmlspecialchars('
    <h1 style="background-color: black; color: white; font-size: large;">CSRF doğrulaması başarısız. 3 saniye içinde tekrar giriş sayfasına yönlendirileceksiniz.</h1>
    ');
    header("Refresh: 3; URL=../login");
    exit;
}

// Kullanıcı giriş bilgilerini temizle
$username = trim($_POST["username"] ?? '');
$password = $_POST["password"] ?? '';

// ERROR HANDLERS
$errors = [];

if (empty($username) || empty($password)) {
    $errors["login_error"] = "Kullanıcı adı veya şifre hatalı.";
} else {
    $result = get_user($pdo, $username);

    if (!$result || !password_verify($password, $result["password"])) {
        $errors["login_error"] = "Kullanıcı adı veya şifre hatalı.";
    }
}

// Brute-force koruması
$ip_address = $_SERVER["REMOTE_ADDR"];
$login_attempts_key = "login_attempts_{$ip_address}";

if (!isset($_SESSION[$login_attempts_key])) {
    $_SESSION[$login_attempts_key] = ["count" => 0, "last_attempt" => time()];
}

$_SESSION[$login_attempts_key]["count"]++;

if ($_SESSION[$login_attempts_key]["count"] > 5) { 
    $wait_time = 300;
    if (time() - $_SESSION[$login_attempts_key]["last_attempt"] < $wait_time) {
        $errors["login_error"] = "Çok fazla başarısız giriş denemesi. Lütfen birkaç dakika bekleyin.";
    } else {
        $_SESSION[$login_attempts_key]["count"] = 1;
        $_SESSION[$login_attempts_key]["last_attempt"] = time();
    }
}

// Eğer hata varsa, oturuma kaydet ve geri yönlendir
if ($errors) {
    $_SESSION["errors_login"] = $errors;
    header("Location: ../login");
    exit();
}

// Giriş başarılı, brute-force sayaçlarını sıfırla
unset($_SESSION[$login_attempts_key]);

// Session Fixation saldırısını önleme
session_regenerate_id(true);

// Kullanıcı bilgilerini oturuma kaydet
$_SESSION["user_id"] = (int) $result["id"];
$_SESSION["user_name"] = htmlspecialchars($result["username"], ENT_QUOTES, 'UTF-8');
$_SESSION["isadmin"] = (int) $result["isadmin"];
$_SESSION["last_regeneration"] = time();

// CSRF token güncelle (Güvenlik için yeni bir CSRF token oluştur)
$_SESSION["csrf_token"] = bin2hex(random_bytes(32));

header("Location: " . ($_SESSION["isadmin"] ? "../admin" : "../orders"));
exit();

?>
