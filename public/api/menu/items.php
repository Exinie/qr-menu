<?php
require_once __DIR__ . "/../../../src/config/db.php";

header('Content-Type: application/json');

// 1. Kategori ID'sinin gönderilip gönderilmediğini kontrol et
if (!isset($_GET['category_id'])) {
    http_response_code(400); // Bad Request
    echo json_encode(['error' => 'Kategori ID belirtilmedi.']);
    exit();
}

// Güvenlik için gelen ID'yi tam sayıya çevir
$categoryId = (int)$_GET['category_id'];

try {
    // 2. Veritabanından ilgili kategorinin ürünlerini çek (güvenli `prepared statement` ile)
    $query = "SELECT item_name AS name, item_price AS price, item_image AS image_url FROM menu_items WHERE category_id = :category_id AND item_available = 1;";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':category_id', $categoryId, PDO::PARAM_INT);
    $stmt->execute();
    
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 3. Eğer hiç ürün bulunamazsa, 404 hatası döndür
    if (!$items) {
        http_response_code(404);
        echo json_encode(['error' => 'Bu kategoride ürün bulunamadı.']);
        exit();
    }

    // 4. Cache-Busting için foreach döngüsü (Kategorilerdekiyle aynı mantık)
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

    // 5. Sonucu JSON olarak bas
    echo json_encode($items, JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    http_response_code(500); // Internal Server Error
    echo json_encode(['error' => 'Bir hata oluştu, lütfen daha sonra tekrar deneyin.']);
}
?>