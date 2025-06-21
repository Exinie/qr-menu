<?php

declare(strict_types=1);

require_once "../includes/config_auth.inc.php";
require_once "../includes/dbh.inc.php";

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

// JSON formatı doğru mu?
if (json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode(["error" => "JSON çözme hatası: " . json_last_error_msg()]);
    exit;
}

// Gerekli veri var mı?
if (!isset($data["items"]) || !is_array($data["items"])) {
    echo json_encode(["error" => "Geçersiz veri formatı"]);
    exit;
}

try {
    $pdo->beginTransaction(); // İşlemleri toplu halde yapmak için

    $stmt = $pdo->prepare("UPDATE menu_items SET sort_order = :sort_order WHERE item_id = :item_id");

    foreach ($data["items"] as $item) {
        // ID ve sort_order boş olamaz
        /* if (empty($item["item_id"]) || !isset($item["sort_order"])) {
            echo json_encode(["error" => "Eksik veri (item_id veya sort_order)"]);
            exit;
        } */

        $stmt->execute([
            ":sort_order" => intval($item["sort_order"]),
            ":item_id" => intval($item["item_id"])
        ]);
    }

    $pdo->commit(); // İşlemleri kaydet

    echo json_encode(["success" => "Sıralama başarıyla güncellendi!"]);
} catch (PDOException $e) {
    $pdo->rollBack(); // Hata olursa işlemi geri al
    echo json_encode(["error" => "Veritabanı hatası: " . $e->getMessage()]);
}
