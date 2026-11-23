<?php

declare(strict_types=1);
require_once __DIR__ . "/../../includes/config_auth.inc.php";

header("Content-Type: application/json"); // Çıktının JSON formatında olmasını zorunlu kılar

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    require_once __DIR__ . "/../../includes/dbh.inc.php";

    $id = (int) $_POST["id"];

    // ID'si 1 olan kullanıcı silinemez
    if ($id === 1) {
        echo json_encode(["success" => false, "error" => "Bu kullanıcı kök kullanıcıdır ve silinemez."]);
        exit;
    }

    try {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = :id");
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            echo json_encode(["success" => true]);
        } else {
            echo json_encode(["success" => false, "error" => "Kullanıcı bulunamadı veya zaten silinmiş."]);
        }
    } catch (PDOException $e) {
        echo json_encode(["success" => false, "error" => "Veritabanı hatası: " . $e->getMessage()]);
    }
} else {
    echo json_encode(["success" => false, "error" => "Geçersiz istek."]);
}
exit;

?>
