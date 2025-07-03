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
    header("Location: ../login");
    exit;
}

// Session ID'yi sadece belli aralıklarla yenile
if (!isset($_SESSION["last_regeneration"]) || time() - $_SESSION["last_regeneration"] > 600) {
    session_regenerate_id(true);
    $_SESSION["last_regeneration"] = time();
}

?>
