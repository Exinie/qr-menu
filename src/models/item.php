<?php

declare(strict_types=1);

function add_product(
    object $pdo,
    string $name,
    string $description,
    float $price,
    int $available,
    int $category_id,
    ?string $image_url
) {
    $pdo->beginTransaction();

    try {
        $sort_stmt = $pdo->prepare("SELECT COALESCE(MAX(sort_order), 0) + 1 FROM menu_items WHERE category_id = :category_id FOR UPDATE");
        $sort_stmt->bindValue(":category_id", $category_id, PDO::PARAM_INT);
        $sort_stmt->execute();
        $sort_order = (int) $sort_stmt->fetchColumn();

        $query = "INSERT INTO menu_items
                  (item_name, item_description, item_price, item_available, category_id, item_image, sort_order)
                  VALUES (:name, :description, :price, :available, :category_id, :image_url, :sort_order);";

        $stmt = $pdo->prepare($query);
        $stmt->bindValue(":name", $name, PDO::PARAM_STR);
        $stmt->bindValue(":description", $description, PDO::PARAM_STR);
        $stmt->bindValue(":price", $price, PDO::PARAM_STR);
        $stmt->bindValue(":available", $available, PDO::PARAM_INT);
        $stmt->bindValue(":category_id", $category_id, PDO::PARAM_INT);
        $stmt->bindValue(":image_url", $image_url, PDO::PARAM_STR);
        $stmt->bindValue(":sort_order", $sort_order, PDO::PARAM_INT);

        $result = $stmt->execute();
        $pdo->commit();
        return $result;
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Database error in add_product(): " . $e->getMessage());
        return false;
    }
}

function get_product_by_id(object $pdo, int $id) {
    $query = "SELECT * FROM menu_items WHERE item_id = :id";
    $stmt = $pdo->prepare($query);
    $stmt->bindValue(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function update_product(
    object $pdo,
    int $id,
    string $name,
    string $description,
    float $price,
    int $available,
    int $category_id,
    ?string $image_url
): bool {
    $pdo->beginTransaction();

    try {
        $curr_stmt = $pdo->prepare("SELECT category_id FROM menu_items WHERE item_id = :id FOR UPDATE");
        $curr_stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $curr_stmt->execute();
        $current = $curr_stmt->fetch(PDO::FETCH_ASSOC);

        if (!$current) {
            $pdo->rollBack();
            return false;
        }

        $category_changed = (int) $current["category_id"] !== $category_id;
        if ($category_changed) {
            $sort_stmt = $pdo->prepare("SELECT COALESCE(MAX(sort_order), 0) + 1 FROM menu_items WHERE category_id = :category_id FOR UPDATE");
            $sort_stmt->bindValue(":category_id", $category_id, PDO::PARAM_INT);
            $sort_stmt->execute();
            $sort_order = (int) $sort_stmt->fetchColumn();

            $query = "UPDATE menu_items
                      SET item_name = :name, item_description = :description, item_price = :price,
                          item_available = :available, category_id = :category_id, item_image = :image_url,
                          sort_order = :sort_order
                      WHERE item_id = :id";
        } else {
            $query = "UPDATE menu_items
                      SET item_name = :name, item_description = :description, item_price = :price,
                          item_available = :available, category_id = :category_id, item_image = :image_url
                      WHERE item_id = :id";
        }

        $stmt = $pdo->prepare($query);
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->bindValue(":name", $name, PDO::PARAM_STR);
        $stmt->bindValue(":description", $description, PDO::PARAM_STR);
        $stmt->bindValue(":price", $price, PDO::PARAM_STR);
        $stmt->bindValue(":available", $available, PDO::PARAM_INT);
        $stmt->bindValue(":category_id", $category_id, PDO::PARAM_INT);
        $stmt->bindValue(":image_url", $image_url, PDO::PARAM_STR);
        if ($category_changed) {
            $stmt->bindValue(":sort_order", $sort_order, PDO::PARAM_INT);
        }

        $result = $stmt->execute();
        $pdo->commit();
        return $result;
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Database error in update_product(): " . $e->getMessage());
        return false;
    }
}

function update_product_sort(object $pdo, int $id, int $sort_order) {
    $query = "UPDATE menu_items
              SET sort_order = :sort_order
              WHERE item_id = :id";

    $stmt = $pdo->prepare($query);
    $stmt->bindValue(":id", $id, PDO::PARAM_INT);
    $stmt->bindValue(":sort_order", $sort_order, PDO::PARAM_INT);

    if (!$stmt->execute()) {
        $errorInfo = $stmt->errorInfo();
        error_log("update_product_sort hatası: " . json_encode($errorInfo));
        return false;
    }

    return true;
}
