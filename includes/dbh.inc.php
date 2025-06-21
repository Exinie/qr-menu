<?php

$host = "localhost";
$dbname = "qr_menu";
$dbuser = "qr_menu";
$dbpassword = "";

// Hata mesajlarını gizlemek için
$displayErrors = true;

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $dbuser, $dbpassword, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false  // SQL Injection önleme
    ]);
} catch (PDOException $e) {
    if ($displayErrors) {
        die("Connection failed: " . $e->getMessage());
    } else {
        die("Veritabanı bağlantı hatası.");
    }
}

?>
