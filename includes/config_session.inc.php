<?php

ini_set('session.use_only_cookies', 1);
ini_set('session.use_strict_mode', 1);

session_set_cookie_params([
    "lifetime" => 600,  
    "domain" => "",  
    "path" => "/",
    "secure" => false,  
    "httponly" => true,  
    "samesite" => "Lax"  
]);

session_start();

// CSRF Token oluştur (Eğer yoksa)
if (!isset($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

// İlk kez giriş yapıldığında güvenlik bilgilerini sakla
if (!isset($_SESSION["user_ip"])) {
    $_SESSION["user_ip"] = $_SERVER["REMOTE_ADDR"];
    $_SESSION["user_agent"] = $_SERVER["HTTP_USER_AGENT"];
}

// Session yenileme işlemleri
if (isset($_SESSION["user_id"])) {
    if (!isset($_SESSION["last_regeneration"]) || time() - $_SESSION["last_regeneration"] >= 600) {
        session_regenerate_id(true);
        $_SESSION["last_regeneration"] = time();
    }
} else {
    if (!isset($_SESSION["last_regeneration"]) || time() - $_SESSION["last_regeneration"] >= 600) {
        session_regenerate_id(true);
        $_SESSION["last_regeneration"] = time();
    }
}

?>
