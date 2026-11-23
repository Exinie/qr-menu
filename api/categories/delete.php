<?php

declare(strict_types=1);
require_once __DIR__ . "/../../includes/config_auth.inc.php";

header("Content-Type: application/json"); // Çıktının JSON formatında olmasını zorunlu kılar

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    require_once __DIR__ . "/../../includes/dbh.inc.php";

    $id = (int) $_POST["id"];

    try {
        $stmt = $pdo->prepare("DELETE FROM menu_categories WHERE category_id = :id");
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            echo json_encode(["success" => true]);
        } else {
            echo json_encode(["success" => false, "error" => "Kategori bulunamadı veya zaten silinmiş."]);
        }
    } catch (PDOException $e) {
        echo json_encode(["success" => false, "error" => "Veritabanı hatası: " . $e->getMessage()]);
    }
} else {
    echo json_encode(["success" => false, "error" => "Geçersiz istek."]);
}
exit;

?>
