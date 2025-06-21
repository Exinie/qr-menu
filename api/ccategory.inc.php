<?php

declare(strict_types=1);

// Gerekli dosyaları dahil edelim
require_once "../includes/config_auth.inc.php";
require_once "../includes/dbh.inc.php";
require_once "../api/ccategory_model.inc.php";
require_once "../api/ccategory_contr.inc.php";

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

if (is_product_name_empty($name)) {
    $errors[] = "Kategori adı boş olamaz.";
}


if (is_product_available_invalid($available)) {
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