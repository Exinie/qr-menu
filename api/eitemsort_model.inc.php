<?php

function update_product_sort(
    object $pdo,
    int $id,
    int $sort_order
) {
    $query = "UPDATE menu_items 
              SET sort_order = :sort_order
              WHERE item_id = :id";

    $stmt = $pdo->prepare($query);
    $stmt->bindValue(":id", $id, PDO::PARAM_INT);
    $stmt->bindValue(":sort_order", $sort_order, PDO::PARAM_INT);

    if (!$stmt->execute()) {
        $errorInfo = $stmt->errorInfo();
        echo json_encode(["error" => "Veritabanı hatası: " . $errorInfo[2]]);
        return false;
    }
    
    return true;
}


?>
