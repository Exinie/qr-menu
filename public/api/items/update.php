<?php

declare(strict_types=1);

require_once __DIR__ . "/../../../src/config/auth.php";
require_once __DIR__ . "/../../../src/config/db.php";
require_once __DIR__ . "/../../../src/models/item.php";
require_once __DIR__ . "/../../../src/upload.php";
require_once __DIR__ . "/../../../src/validation.php";

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["error" => "Geçersiz istek"]);
    exit;
}

// Form verilerini al
$item_id = isset($_POST["edititemtId"]) ? intval($_POST["edititemtId"]) : 0;
$name = trim($_POST["edititemName"] ?? "");
$description = trim($_POST["edititemDescription"] ?? "");
$price = $_POST["edititemPrice"] ?? "";
$available = $_POST["edititemAvailable"] ?? "";
$category_id = $_POST["edititemCategoryId"] ?? "";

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
$image_url = null;
$uploaded_image_path = null;

// Resim yükleme işlemi
if (isset($_FILES["edititemImage"]) && $_FILES["edititemImage"]["error"] === UPLOAD_ERR_OK) {
    $image_name = uniqid("img_", true) . ".webp";
    $image_path = $upload_dir . $image_name;
    $image_url = $upload_url_base . $image_name;

    $image = $_FILES["edititemImage"];
    $image_temp = imagecreatefromstring(file_get_contents($image["tmp_name"]));
    
    if ($image_temp) {
        if (imagewebp($image_temp, $image_path, 80)) {
            imagedestroy($image_temp);
            $uploaded_image_path = $image_path;
        } else {
            echo json_encode(["error" => "Resim dosyası kaydedilemedi!"]);
            exit;
        }
    } else {
        echo json_encode(["error" => "Resim işlenirken hata oluştu."]);
        exit;
    }
}

// Eski resmi koruma
$old_product = get_product_by_id($pdo, $item_id);
if (!$old_product) {
    if ($uploaded_image_path !== null && is_file($uploaded_image_path)) {
        @unlink($uploaded_image_path);
    }
    echo json_encode(["error" => "Ürün bulunamadı."]);
    exit;
}

if (!$image_url) {
    $image_url = $old_product["item_image"] ?? null;
}

$success = update_product(
    $pdo,
    $item_id,
    $name,
    $description,
    floatval($price),
    intval($available),
    intval($category_id),
    $image_url
);

if ($success) {
    if ($uploaded_image_path !== null && ($old_product["item_image"] ?? null) !== $image_url) {
        delete_uploaded_image($old_product["item_image"] ?? null);
    }
    echo json_encode(["success" => "Ürün başarıyla güncellendi.", "image_url" => $image_url]);
} else {
    if ($uploaded_image_path !== null && is_file($uploaded_image_path)) {
        @unlink($uploaded_image_path);
    }
    echo json_encode(["error" => "Ürün güncellenirken bir hata oluştu."]);
}