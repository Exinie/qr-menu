<?php
require_once __DIR__ . "/../../../src/config/db.php";

header('Content-Type: application/json');

try {
    $query = "SELECT category_id AS id, category_name AS name, image_url FROM menu_categories WHERE category_available = 1 ORDER BY sort_order ASC;";
    $stmt = $pdo->prepare($query);
    $stmt->execute(); 
    
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Cache-Busting
    foreach ($categories as &$category) {
        if (!empty($category['image_url'])) {
            
            $imagePathOnServer = __DIR__ . '/../..' . $category['image_url'];

            if (file_exists($imagePathOnServer)) {
                $version = filemtime($imagePathOnServer);
                $category['image_url'] = $category['image_url'] . '?v=' . $version;
            } else {
                $category['image_url'] = null;
            }
        }
    }
    unset($category);

    echo json_encode($categories, JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    echo json_encode(['error' => 'Bir hata oluştu, lütfen daha sonra tekrar deneyin.']);
}
?>