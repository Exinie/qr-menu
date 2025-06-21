<?php

/*  Bu dosyayı çağıran tüm dosyalar yetki denetiminden geçer.
    Session üzerinden bunun kontrolleri yapılır, eğer kontroller sağlanmazsa giriş sayfasına yönlendirilir.
*/

session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["isadmin"] !== 1) {
    header("Location: ../login");
    die();
}

// Güvenlik: Kullanıcı IP ve User-Agent doğrulaması
if (!isset($_SESSION["user_ip"]) || $_SESSION["user_ip"] !== $_SERVER["REMOTE_ADDR"] ||
    !isset($_SESSION["user_agent"]) || $_SESSION["user_agent"] !== $_SERVER["HTTP_USER_AGENT"]) {
    session_destroy();
    header("Location: ../login");
    die();
}

// Kullanıcı doğrulandı, session güvenliği artırıldı
session_regenerate_id(true);

?>
