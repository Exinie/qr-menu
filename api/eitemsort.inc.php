<?php

declare(strict_types=1);

require_once "../includes/config_auth.inc.php";
require_once "../includes/dbh.inc.php";
require_once "../api/eitemsort_model.inc.php";
require_once "../api/eitemsort_contr.inc.php";

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["error" => "Geçersiz istek"]);
    exit;
}

// JSON verisini al
$inputData = json_decode(file_get_contents("php://input"), true);

if (!isset($inputData['items']) || !is_array($inputData['items'])) {
    echo json_encode(["error" => "Geçersiz veri formatı."]);
    exit;
}

$items = $inputData['items'];
$errors = [];

foreach ($items as $item) {
    // item_id'yi doğru türde al
    $item_id = intval($item['item_id']);  // Burada intval() kullanarak tamsayıya dönüştürüyoruz
    $sort_order = $item['sort_order'];

    // Her bir ürün için güncelleme yap
    $success = update_product_sort($pdo, $item_id, $sort_order);

    if (!$success) {
        $errors[] = "Ürün ID {$item_id} güncellenemedi.";
    }
}

if (empty($errors)) {
    echo json_encode(["success" => "Ürünler başarıyla güncellendi."]);
} else {
    echo json_encode(["error" => implode(", ", $errors)]);
}
?>
