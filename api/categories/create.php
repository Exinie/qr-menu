<?php

declare(strict_types=1);

// Gerekli dosyaları dahil edelim
require_once __DIR__ . "/../../includes/config_auth.inc.php";
require_once __DIR__ . "/../../includes/dbh.inc.php";
require_once __DIR__ . "/../../includes/models/category.php";
require_once __DIR__ . "/../../includes/validation.php";

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["error" => "Geçersiz istek"]);
    exit;
}

// Form verilerini al
$name = trim($_POST["categoryName"] ?? "");
$description = trim($_POST["categoryDescription"] ?? "");
$available = $_POST["categoryAvailable"] ?? "";

// Hata kontrolü
$errors = [];

if (is_name_empty($name)) {
    $errors[] = "Kategori adı boş olamaz.";
}
if (is_too_long($name, 64)) {
    $errors[] = "Kategori adı en fazla 64 karakter olabilir.";
}
if (is_too_long($description, 256)) {
    $errors[] = "Açıklama en fazla 256 karakter olabilir.";
}


if (is_available_invalid($available)) {
    $errors[] = "Görünürlüğü geçerli olmalıdır.";
}

if (!empty($errors)) {
    echo json_encode(["error" => $errors]);
    exit;
}

$success = add_category(
    $pdo,
    $name,
    $description,
    intval($available),
);

if ($success) {
    echo json_encode(["success" => "Kategori başarıyla eklendi."]);
} else {
    echo json_encode(["error" => "Kategori eklenirken bir hata oluştu."]);
}