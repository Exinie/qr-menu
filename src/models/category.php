<?php

declare(strict_types=1);

require_once __DIR__ . "/../upload.php";

function add_category(object $pdo, string $name, string $description, int $available) {
    $pdo->beginTransaction();

    try {
        $sort_order = (int) $pdo->query("SELECT COALESCE(MAX(sort_order), 0) + 1 FROM menu_categories FOR UPDATE")->fetchColumn();

        $query = "INSERT INTO menu_categories
                  (category_name, category_description, category_available, sort_order)
                  VALUES (:name, :description, :available, :sort_order);";

        $stmt = $pdo->prepare($query);
        $stmt->bindValue(":name", $name, PDO::PARAM_STR);
        $stmt->bindValue(":description", $description, PDO::PARAM_STR);
        $stmt->bindValue(":available", $available, PDO::PARAM_INT);
        $stmt->bindValue(":sort_order", $sort_order, PDO::PARAM_INT);

        $result = $stmt->execute();
        $pdo->commit();
        return $result;
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Database error in add_category(): " . $e->getMessage());
        return false;
    }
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
        $cat_stmt = $pdo->prepare("SELECT image_url FROM menu_categories WHERE category_id = :id");
        $cat_stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $cat_stmt->execute();
        $category_image = $cat_stmt->fetchColumn();

        $img_stmt = $pdo->prepare("SELECT item_image FROM menu_items WHERE category_id = :id AND item_image IS NOT NULL");
        $img_stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $img_stmt->execute();
        $item_images = $img_stmt->fetchAll(PDO::FETCH_COLUMN);

        $stmt = $pdo->prepare("DELETE FROM menu_items WHERE category_id = :id");
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        $deleted_items = $stmt->rowCount();

        $stmt = $pdo->prepare("DELETE FROM menu_categories WHERE category_id = :id");
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();

        $pdo->commit();

        foreach ($item_images as $image) {
            delete_uploaded_image(is_string($image) ? $image : null);
        }
        delete_uploaded_image(is_string($category_image) ? $category_image : null);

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
