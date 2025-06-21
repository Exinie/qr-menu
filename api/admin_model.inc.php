<?php

declare(strict_types=1);

// Sadece yetkisi olanlar bu sayfaya erişebilir. Bunun denetimi için config_auth.inc.php dosyası çağırılır.
require_once "../includes/config_auth.inc.php";

function get_all_users(PDO $pdo): array {
    try {
        $query = "SELECT id, username, email, isadmin, created_at FROM users";
        $stmt = $pdo->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: []; // Boş sonuç dönerse, boş array döndür.
    } catch (PDOException $e) {
        error_log("Database error in get_all_users(): " . $e->getMessage());
        return [];
    }
}

function get_all_product_categories(PDO $pdo): array {
    try {
        $query = "SELECT category_id, category_name, category_description, sort_order FROM menu_categories";
        $stmt = $pdo->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: []; // Boş sonuç dönerse, boş array döndür.
    } catch (PDOException $e) {
        error_log("Database error in get_all_product_categories(): " . $e->getMessage());
        return [];
    }
}


?>