<?php

declare(strict_types=1);

require_once __DIR__ . "/../../../src/config/auth.php";
require_once __DIR__ . "/../../../src/config/db.php";
require_once __DIR__ . "/../../../src/models/category.php";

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

try {
    $pdo->beginTransaction();

    foreach ($categories as $category) {
        if (!is_array($category) || !isset($category['category_id'], $category['sort_order'])) {
            $errors[] = "Geçersiz kategori sırası verisi.";
            continue;
        }

        $category_id = intval($category['category_id']);
        $sort_order = intval($category['sort_order']);

        if ($category_id <= 0) {
            $errors[] = "Geçersiz kategori ID: {$category_id}";
            continue;
        }

        if (!update_category_sort($pdo, $category_id, $sort_order)) {
            $errors[] = "Kategori ID {$category_id} güncellenemedi.";
        }
    }

    if (empty($errors)) {
        $pdo->commit();
        echo json_encode(["success" => "Kategoriler başarıyla güncellendi."]);
    } else {
        $pdo->rollBack();
        echo json_encode(["error" => implode(", ", $errors)]);
    }
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log("Database error in categories/sort.php: " . $e->getMessage());
    echo json_encode(["error" => "Sıralama kaydedilirken bir hata oluştu."]);
}
?>
