<?php

$env = false;
foreach ([__DIR__ . "/../../.env", __DIR__ . "/../.env"] as $env_path) {
    if (@is_readable($env_path)) {
        $env = parse_ini_file($env_path, false, INI_SCANNER_RAW);
        break;
    }
}

if ($env === false) {
    error_log("dbh.inc.php: .env dosyası bulunamadı veya okunamadı.");
    http_response_code(500);
    die("Database connection failed.");
}

$host = $env["DB_HOST"] ?? "localhost";
$dbname = $env["DB_NAME"] ?? "";
$dbuser = $env["DB_USER"] ?? "";
$dbpassword = $env["DB_PASS"] ?? "";

// Hata mesajlarını gizlemek için
$displayErrors = ($env["DISPLAY_ERRORS"] ?? "0") === "1";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $dbuser, $dbpassword, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
} catch (PDOException $e) {
    error_log("Database connection failed: " . $e->getMessage());
    http_response_code(500);
    if ($displayErrors) {
        die("Database connection failed: " . $e->getMessage());
    } else {
        die("Database connection failed.");
    }
}

?>
