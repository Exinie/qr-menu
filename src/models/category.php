<?php

declare(strict_types=1);

function add_category(object $pdo, string $name, string $description, int $available) {
    $query = "INSERT INTO menu_categories
              (category_name, category_description, category_available)
              VALUES (:name, :description, :available);";

    $stmt = $pdo->prepare($query);
    $stmt->bindValue(":name", $name, PDO::PARAM_STR);
    $stmt->bindValue(":description", $description, PDO::PARAM_STR);
    $stmt->bindValue(":available", $available, PDO::PARAM_INT);

    return $stmt->execute();
}

// ID'ye göre kategoriyi getirir (eski resmi bulmak için)
function get_category_by_id(object $pdo, int $id) {
    $query = "SELECT * FROM menu_categories WHERE category_id = :id";
    $stmt = $pdo->prepare($query);
    $stmt->bindValue(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function update_category(
    object $pdo,
    int $id,
    string $name,
    string $description,
    int $available,
    ?string $image_url
) {
    $query = "UPDATE menu_categories
              SET category_name = :name, category_description = :description,
                  category_available = :available, image_url = :image_url
              WHERE category_id = :id";

    $stmt = $pdo->prepare($query);
    $stmt->bindValue(":id", $id, PDO::PARAM_INT);
    $stmt->bindValue(":name", $name, PDO::PARAM_STR);
    $stmt->bindValue(":description", $description, PDO::PARAM_STR);
    $stmt->bindValue(":available", $available, PDO::PARAM_INT);
    $stmt->bindValue(":image_url", $image_url, PDO::PARAM_STR);

    return $stmt->execute();
}

function update_category_sort(object $pdo, int $id, int $sort_order) {
    $query = "UPDATE menu_categories SET sort_order = :sort_order WHERE category_id = :id";

    $stmt = $pdo->prepare($query);
    $stmt->bindValue(":id", $id, PDO::PARAM_INT);
    $stmt->bindValue(":sort_order", $sort_order, PDO::PARAM_INT);

    if (!$stmt->execute()) {
        $errorInfo = $stmt->errorInfo();
        error_log("update_category_sort hatası: " . json_encode($errorInfo));
        return false;
    }

    return true;
}

function delete_category_with_items(object $pdo, int $id): int {
    $pdo->beginTransaction();

    try {
        $stmt = $pdo->prepare("DELETE FROM menu_items WHERE category_id = :id");
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        $deleted_items = $stmt->rowCount();

        $stmt = $pdo->prepare("DELETE FROM menu_categories WHERE category_id = :id");
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();

        $pdo->commit();
        return $deleted_items;
    } catch (PDOException $e) {
        $pdo->rollBack();
        throw $e;
    }
}

function hide_category(object $pdo, int $id): void {
    $stmt = $pdo->prepare("UPDATE menu_categories SET category_available = 0 WHERE category_id = :id");
    $stmt->bindValue(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
}
