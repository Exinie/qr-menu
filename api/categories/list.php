<?php

// Yetki kontrolü
require_once __DIR__ . "/../../includes/config_auth.inc.php";
require_once __DIR__ . "/../../includes/dbh.inc.php";

header('Content-Type: application/json');

try {
    $query = "SELECT category_id, category_name, category_description, category_available, sort_order FROM menu_categories ORDER BY sort_order ASC;";
    $stmt = $pdo->prepare($query);
    $stmt->execute(); 
    
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // XSS koruması ekleyerek veriyi güvenli hale getiriyoruz
    array_walk_recursive($categories, function (&$value) {
        $value = htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    });

    echo json_encode($categories, JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    // Canlı sistemde hata detaylarını göstermemelisin!
    error_log("Database error: " . $e->getMessage());
    echo json_encode(['error' => 'Bir hata oluştu, lütfen daha sonra tekrar deneyin.']);
}
?>
