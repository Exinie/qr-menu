<?php

// Yetki kontrolü
require_once __DIR__ . "/../../../src/config/auth.php";
require_once __DIR__ . "/../../../src/config/db.php";

header('Content-Type: application/json');

try {
    $query = "SELECT category_id, category_name, category_description, category_available, sort_order FROM menu_categories ORDER BY sort_order ASC;";
    $stmt = $pdo->prepare($query);
    $stmt->execute(); 
    
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($categories, JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    echo json_encode(['error' => 'Bir hata oluştu, lütfen daha sonra tekrar deneyin.']);
}
?>
