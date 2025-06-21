<?php

declare(strict_types=1);

require_once "../includes/config_auth.inc.php";
require_once "../includes/dbh.inc.php";
require_once "../api/ecategorysort_model.inc.php";
require_once "../api/ecategorysort_contr.inc.php";

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["error" => "Geçersiz istek"]);
    exit;
}

// JSON verisini al
$inputData = json_decode(file_get_contents("php://input"), true);

if (!isset($inputData['categories']) || !is_array($inputData['categories'])) {
    echo json_encode(["error" => "Geçersiz veri formatı."]);
    exit;
}

$categories = $inputData['categories'];
$errors = [];

foreach ($categories as $category) {
    $category_id = intval($category['category_id']);
    $sort_order = intval($category['sort_order']);

    if ($category_id <= 0) {
        $errors[] = "Geçersiz kategori ID: {$category_id}";
        continue;
    }

    $success = update_category_sort($pdo, $category_id, $sort_order);

    if (!$success) {
        $errors[] = "Kategori ID {$category_id} güncellenemedi.";
    }
}

if (empty($errors)) {
    echo json_encode(["success" => "Kategoriler başarıyla güncellendi."]);
} else {
    echo json_encode(["error" => implode(", ", $errors)]);
}
?>
