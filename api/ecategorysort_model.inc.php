<?php

function update_category_sort(object $pdo, int $id, int $sort_order) {
    $query = "UPDATE menu_categories SET sort_order = :sort_order WHERE category_id = :id";

    $stmt = $pdo->prepare($query);
    $stmt->bindValue(":id", $id, PDO::PARAM_INT);
    $stmt->bindValue(":sort_order", $sort_order, PDO::PARAM_INT);

    if (!$stmt->execute()) {
        $errorInfo = $stmt->errorInfo();
        file_put_contents("../logs/sql_errors.log", date("[Y-m-d H:i:s]") . " Hata: " . json_encode($errorInfo) . "\n", FILE_APPEND);
        return false;
    }

    return true;
}
?>
