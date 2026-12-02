<?php
require_once __DIR__ . "/../../../src/config/db.php";

header('Content-Type: application/json');

if (!isset($_GET['category_id'])) {
    http_response_code(400); // Bad Request
    echo json_encode(['error' => 'Kategori ID belirtilmedi.']);
    exit();
}

$categoryId = (int)$_GET['category_id'];

try {
    $query = "SELECT item_name AS name, item_price AS price, item_image AS image_url FROM menu_items WHERE category_id = :category_id AND item_available = 1 ORDER BY sort_order ASC;";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':category_id', $categoryId, PDO::PARAM_INT);
    $stmt->execute();
    
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$items) {
        http_response_code(404);
        echo json_encode(['error' => 'Bu kategoride ürün bulunamadı.']);
        exit();
    }

    // Cache-Busting
    foreach ($items as &$item) {
        if (!empty($item['image_url'])) {
            $imagePathOnServer = __DIR__ . '/../..' . $item['image_url'];

            if (file_exists($imagePathOnServer)) {
                $version = filemtime($imagePathOnServer);
                $item['image_url'] = $item['image_url'] . '?v=' . $version;
            } else {
                $item['image_url'] = null;
            }
        }
    }
    unset($item);

    echo json_encode($items, JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    http_response_code(500); // Internal Server Error
    echo json_encode(['error' => 'Bir hata oluştu, lütfen daha sonra tekrar deneyin.']);
}
?>