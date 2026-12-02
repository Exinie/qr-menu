<?php

declare(strict_types=1);

require_once __DIR__ . "/../../../src/config/auth.php";
require_once __DIR__ . "/../../../src/config/db.php";
require_once __DIR__ . "/../../../src/models/category.php";
require_once __DIR__ . "/../../../src/upload.php";
require_once __DIR__ . "/../../../src/validation.php";

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["error" => "Geçersiz istek"]);
    exit;
}

// Form verilerini al
$category_id = isset($_POST["editcategoryId"]) ? intval($_POST["editcategoryId"]) : 0;
$name = trim($_POST["editcategoryName"] ?? "");
$description = trim($_POST["editcategoryDescription"] ?? "");
$available = $_POST["editcategoryAvailable"] ?? "";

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

$upload_error = null;
$uploaded = save_uploaded_image($_FILES["editcategoryImage"] ?? null, "cat_img_", $upload_error);
if ($upload_error !== null) {
    echo json_encode(["error" => $upload_error]);
    exit;
}

$image_url = $uploaded["url"] ?? null;
$uploaded_image_path = $uploaded["path"] ?? null;

$old_category = $category_id > 0 ? get_category_by_id($pdo, $category_id) : false;
if (!$old_category) {
    if ($uploaded_image_path !== null && is_file($uploaded_image_path)) {
        @unlink($uploaded_image_path);
    }
    echo json_encode(["error" => "Kategori bulunamadı."]);
    exit;
}

// Yeni resim yüklenmediyse eski resmi koruma
if (!$image_url) {
    $image_url = $old_category["image_url"] ?? null;
}

// Veritabanını güncelleme işlemi
$success = update_category(
    $pdo,
    $category_id,
    $name,
    $description,
    intval($available),
    $image_url
);

if ($success) {
    if ($uploaded_image_path !== null && ($old_category["image_url"] ?? null) !== $image_url) {
        delete_uploaded_image($old_category["image_url"] ?? null);
    }
    echo json_encode(["success" => "Kategori başarıyla güncellendi.", "image_url" => $image_url]);
} else {
    if ($uploaded_image_path !== null && is_file($uploaded_image_path)) {
        @unlink($uploaded_image_path);
    }
    echo json_encode(["error" => "Kategori güncellenirken bir hata oluştu."]);
}   