<?php

declare(strict_types=1);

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

// --- GÖRSEL YÜKLEME MANTIĞI (ÜRÜNLERDEN KOPYALANDI VE UYARLANDI) ---

// Ortam bağımsız dosya ve URL ayarları
$upload_dir = __DIR__ . '/../../uploads/';
$upload_url_base = '/uploads/';
$image_url = null;

// Yeni resim yükleme işlemi
if (isset($_FILES["editcategoryImage"]) && $_FILES["editcategoryImage"]["error"] === UPLOAD_ERR_OK) {
    $image_name = uniqid("cat_img_", true) . ".webp"; // Önek değiştirildi
    $image_path = $upload_dir . $image_name;
    $image_url = $upload_url_base . $image_name;

    $image = $_FILES["editcategoryImage"];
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
}

// Yeni resim yüklenmediyse eski resmi koruma
if (!$image_url && $category_id > 0) {
    $old_category = get_category_by_id($pdo, $category_id);
    $image_url = $old_category["image_url"] ?? null;
}

// Veritabanını güncelleme işlemi
$success = update_category(
    $pdo,
    $category_id,
    $name,
    $description,
    intval($available),
    $image_url // Yeni image_url parametresi eklendi
);

if ($success) {
    echo json_encode(["success" => "Kategori başarıyla güncellendi.", "image_url" => $image_url]);
} else {
    echo json_encode(["error" => "Kategori güncellenirken bir hata oluştu."]);
}   