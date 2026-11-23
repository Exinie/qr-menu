<?php

declare(strict_types=1);

// Gerekli dosyaları dahil edelim
require_once __DIR__ . "/../../includes/config_auth.inc.php";
require_once __DIR__ . "/../../includes/dbh.inc.php";
require_once __DIR__ . "/../../includes/models/item.php";
require_once __DIR__ . "/../../includes/validation.php";

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["error" => "Geçersiz istek"]);
    exit;
}

// Form verilerini al
$item_id = isset($_POST["itemtId"]) ? intval($_POST["itemtId"]) : 0;
$name = trim($_POST["itemName"] ?? "");
$description = trim($_POST["itemDescription"] ?? "");
$price = $_POST["itemPrice"] ?? "";
$available = $_POST["itemAvailable"] ?? "";
$category_id = $_POST["itemCategoryId"] ?? "";
$cost = $_POST["itemCost"] ?? "";
$preparation_time = $_POST["itemPreparationTime"] ?? "";
$tags = trim($_POST["itemTags"] ?? "");
$stock_quantity = $_POST["itemStockQuantity"] ?? "";
$sort_order = $_POST["itemShortOrder"] ?? "";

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
if (is_too_long($tags, 128)) {
    $errors[] = "Etiketler en fazla 128 karakter olabilir.";
}
if (is_too_long($preparation_time, 16)) {
    $errors[] = "Hazırlanma süresi en fazla 16 karakter olabilir.";
}

/* if (is_stock_invalid($stock_quantity)) {
    $errors[] = "Stok miktarı sıfırdan küçük olamaz.";
} /*

/* if (is_preparation_time_invalid($preparation_time)) {
    $errors[] = "Hazırlanma süresi sıfırdan küçük olamaz.";
} /*

if (is_available_invalid($available)) {
    $errors[] = "Menüde olup olmadığı geçerli olmalıdır.";
} */

if (!empty($errors)) {
    echo json_encode(["error" => $errors]);
    exit;
}

// Ortam bağımsız dosya ve URL ayarları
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
    $image_url = null; // Resim yüklenmediyse null kalır
}


/* if (!$image_url) {
    $old_product = get_product_by_id($pdo, $item_id);
    $image_url = $old_product["item_image"] ?? null;
} */

$success = add_product(
    $pdo,
    $name,
    $description,
    floatval($price),
    intval($available),
    intval($category_id),
    $image_url,
    floatval($cost),
    intval($preparation_time),
    $tags,
    intval($stock_quantity),
    intval($sort_order)
);

if ($success) {
    echo json_encode(["success" => "Ürün başarıyla eklendi.", "image_url" => $image_url]);
} else {
    echo json_encode(["error" => "Ürün güncellenirken bir hata oluştu."]);
}