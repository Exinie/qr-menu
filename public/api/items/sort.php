<?php

declare(strict_types=1);

require_once __DIR__ . "/../../../src/config/auth.php";
require_once __DIR__ . "/../../../src/config/db.php";
require_once __DIR__ . "/../../../src/models/item.php";

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["error" => "Geçersiz istek"]);
    exit;
}

$inputData = json_decode(file_get_contents("php://input"), true);

if (!isset($inputData['items']) || !is_array($inputData['items'])) {
    echo json_encode(["error" => "Geçersiz veri formatı."]);
    exit;
}

$items = $inputData['items'];
$errors = [];

try {
    $pdo->beginTransaction();

    foreach ($items as $item) {
        if (!is_array($item) || !isset($item['item_id'], $item['sort_order'])) {
            $errors[] = "Geçersiz ürün sırası verisi.";
            continue;
        }

        $item_id = intval($item['item_id']);
        $sort_order = intval($item['sort_order']);

        if ($item_id <= 0) {
            $errors[] = "Geçersiz ürün ID: {$item_id}";
            continue;
        }

        if (!update_product_sort($pdo, $item_id, $sort_order)) {
            $errors[] = "Ürün ID {$item_id} güncellenemedi.";
        }
    }

    if (empty($errors)) {
        $pdo->commit();
        echo json_encode(["success" => "Ürünler başarıyla güncellendi."]);
    } else {
        $pdo->rollBack();
        echo json_encode(["error" => implode(", ", $errors)]);
    }
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log("Database error in items/sort.php: " . $e->getMessage());
    echo json_encode(["error" => "Sıralama kaydedilirken bir hata oluştu."]);
}
?>
