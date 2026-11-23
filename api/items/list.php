<?php

// Yetki kontrolü
require_once __DIR__ . "/../../includes/config_auth.inc.php";
require_once __DIR__ . "/../../includes/dbh.inc.php";

header('Content-Type: application/json');

// category_id parametresi kontrol ediliyor
if (!isset($_GET['category_id']) || !is_numeric($_GET['category_id'])) {
    echo json_encode(['error' => 'Geçersiz kategori ID']);
    exit;
}

$category_id = intval($_GET['category_id']);

try {
    $query = "SELECT item_id, item_name, item_description, item_price, item_available, category_id,  item_image, item_cost, preparation_time, item_tags, stock_quantity, sort_order
              FROM menu_items WHERE category_id = :category_id ORDER BY sort_order ASC;";

    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':category_id', $category_id, PDO::PARAM_INT);
    $stmt->execute();
    
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // XSS koruması için tüm çıktıyı temizliyoruz
    array_walk_recursive($products, function (&$value) {
        $value = htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    });

    echo json_encode($products, JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    // Hata detaylarını kullanıcıya göstermeden logluyoruz
    error_log("Database error: " . $e->getMessage());
    echo json_encode(['error' => 'Bir hata oluştu, lütfen daha sonra tekrar deneyin.']);
}
?>
