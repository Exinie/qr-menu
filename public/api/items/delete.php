<?php

declare(strict_types=1);
require_once __DIR__ . "/../../../src/config/auth.php";

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    require_once __DIR__ . "/../../../src/config/db.php";
    require_once __DIR__ . "/../../../src/models/item.php";
    require_once __DIR__ . "/../../../src/upload.php";

    $id = (int) ($_POST["id"] ?? 0);

    try {
        $old_product = get_product_by_id($pdo, $id);

        $stmt = $pdo->prepare("DELETE FROM menu_items WHERE item_id = :id");
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            delete_uploaded_image($old_product["item_image"] ?? null);
            echo json_encode(["success" => true]);
        } else {
            echo json_encode(["success" => false, "error" => "Ürün bulunamadı veya zaten silinmiş."]);
        }
    } catch (PDOException $e) {
        error_log("Database error in items/delete.php: " . $e->getMessage());
        echo json_encode(["success" => false, "error" => "Bir hata oluştu, lütfen daha sonra tekrar deneyin."]);
    }
} else {
    echo json_encode(["success" => false, "error" => "Geçersiz istek."]);
}
exit;

?>
