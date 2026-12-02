<?php

declare(strict_types=1);

// Gerekli dosyaları dahil edelim
require_once __DIR__ . "/../../../src/config/auth.php";
require_once __DIR__ . "/../../../src/config/db.php";
require_once __DIR__ . "/../../../src/models/item.php";
require_once __DIR__ . "/../../../src/validation.php";

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["error" => "Geçersiz istek"]);
    exit;
}

// Form verilerini al
$name = trim($_POST["itemName"] ?? "");
$description = trim($_POST["itemDescription"] ?? "");
$price = $_POST["itemPrice"] ?? "";
$available = $_POST["itemAvailable"] ?? "";
$category_id = $_POST["itemCategoryId"] ?? "";

// Hata kontrolü
$errors = [];

if (is_name_empty($name)) {
    $errors[] = "Ürün adı boş olamaz.";
}

if (is_price_invalid($price)) {
    $errors[] = "Fiyat geçerli bir sayı olmalıdır.";
}

if (is_category_id_invalid($category_id)) {
    $errors[] = "Kategori geçerli bir ID olmalıdır.";
}
if (is_too_long($name, 64)) {
    $errors[] = "Ürün adı en fazla 64 karakter olabilir.";
}
if (is_too_long($description, 256)) {
    $errors[] = "Açıklama en fazla 256 karakter olabilir.";
}

if (is_available_invalid($available)) {
    $errors[] = "Menüde olup olmadığı geçerli olmalıdır.";
}

if (!empty($errors)) {
    echo json_encode(["error" => $errors]);
    exit;
}

$upload_dir = __DIR__ . '/../../uploads/';
$upload_url_base = '/uploads/';
$image_name = uniqid("img_", true) . ".webp";

$image_path = $upload_dir . $image_name;
$image_url = $upload_url_base . $image_name;

// Resim yükleme işlemi
if (isset($_FILES["itemImage"]) && $_FILES["itemImage"]["error"] === UPLOAD_ERR_OK) {
    $image = $_FILES["itemImage"];
    $image_temp = imagecreatefromstring(file_get_contents($image["tmp_name"]));
    
    if ($image_temp) {
        if (imagewebp($image_temp, $image_path, 80)) {
            imagedestroy($image_temp);
        } else {
            echo json_encode(["error" => "Resim dosyası kaydedilemedi!"]);
            exit;
        }
    } else {
        echo json_encode(["error" => "Resim işlenirken hata oluştu."]);
        exit;
    }
} else {
    $image_url = null;
}

$success = add_product(
    $pdo,
    $name,
    $description,
    floatval($price),
    intval($available),
    intval($category_id),
    $image_url
);

if ($success) {
    echo json_encode(["success" => "Ürün başarıyla eklendi.", "image_url" => $image_url]);
} else {
    if ($image_url !== null && is_file($image_path)) {
        @unlink($image_path);
    }
    echo json_encode(["error" => "Ürün eklenirken bir hata oluştu."]);
}