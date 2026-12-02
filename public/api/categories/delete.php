<?php

declare(strict_types=1);
require_once __DIR__ . "/../../../src/config/auth.php";

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    require_once __DIR__ . "/../../../src/config/db.php";
    require_once __DIR__ . "/../../../src/models/category.php";

    $id = (int) ($_POST["id"] ?? 0);
    $confirm_name = trim((string) ($_POST["confirm_name"] ?? ""));

    try {
        $category = get_category_by_id($pdo, $id);

        if (!$category) {
            echo json_encode(["success" => false, "error" => "Kategori bulunamadı veya zaten silinmiş."]);
        } elseif ($confirm_name !== $category["category_name"]) {
            echo json_encode(["success" => false, "error" => "Onay için yazılan ad kategori adıyla eşleşmiyor."]);
        } else {
            $deleted_items = delete_category_with_items($pdo, $id);
            echo json_encode(["success" => true, "deleted_items" => $deleted_items]);
        }
    } catch (PDOException $e) {
        error_log("Database error in categories/delete.php: " . $e->getMessage());
        echo json_encode(["success" => false, "error" => "Bir hata oluştu, lütfen daha sonra tekrar deneyin."]);
    }
} else {
    echo json_encode(["success" => false, "error" => "Geçersiz istek."]);
}
exit;

?>
