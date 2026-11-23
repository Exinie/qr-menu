<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Kullanıcı oturumu ve admin yetkisi kontrolü
if (!isset($_SESSION["user_id"]) || $_SESSION["isadmin"] !== 1) {
    header("Location: /login");
    exit;
}

// IP ve User-Agent kontrolü
if (!isset($_SESSION["user_ip"]) || $_SESSION["user_ip"] !== $_SERVER["REMOTE_ADDR"] ||
    !isset($_SESSION["user_agent"]) || $_SESSION["user_agent"] !== $_SERVER["HTTP_USER_AGENT"]) {
    session_unset();
    session_destroy();
    header("Location: /login");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $csrf_token = $_SERVER["HTTP_X_CSRF_TOKEN"] ?? $_POST["csrf_token"] ?? "";

    if (empty($_SESSION["csrf_token"]) || !is_string($csrf_token) || !hash_equals($_SESSION["csrf_token"], $csrf_token)) {
        http_response_code(403);
        header("Content-Type: application/json");
        echo json_encode(["error" => "Güvenlik doğrulaması başarısız oldu. Sayfayı yenileyip tekrar deneyin."]);
        exit;
    }
}

// Session ID'yi belirlenmiş aralıkla yenile
if (!isset($_SESSION["last_regeneration"]) || time() - $_SESSION["last_regeneration"] > 600) {
    session_regenerate_id(true);
    $_SESSION["last_regeneration"] = time();
}

?>
