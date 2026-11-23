<?php

declare(strict_types=1);

function add_product(
    object $pdo,
    string $name,
    string $description,
    float $price,
    int $available,
    int $category_id,
    ?string $image_url,
    float $cost,
    int $preparation_time,
    string $tags,
    int $stock_quantity,
    int $sort_order
) {
    $query = "INSERT INTO menu_items
              (item_name, item_description, item_price, item_available, category_id, item_image, item_cost, preparation_time, item_tags, stock_quantity, sort_order)
              VALUES (:name, :description, :price, :available, :category_id, :image_url, :cost, :preparation_time, :tags, :stock_quantity, :sort_order);";

    $stmt = $pdo->prepare($query);
    $stmt->bindValue(":name", $name, PDO::PARAM_STR);
    $stmt->bindValue(":description", $description, PDO::PARAM_STR);
    $stmt->bindValue(":price", $price, PDO::PARAM_STR);
    $stmt->bindValue(":available", $available, PDO::PARAM_INT);
    $stmt->bindValue(":category_id", $category_id, PDO::PARAM_INT);
    $stmt->bindValue(":image_url", $image_url, PDO::PARAM_STR);
    $stmt->bindValue(":cost", $cost, PDO::PARAM_STR);
    $stmt->bindValue(":preparation_time", $preparation_time, PDO::PARAM_INT);
    $stmt->bindValue(":tags", $tags, PDO::PARAM_STR);
    $stmt->bindValue(":stock_quantity", $stock_quantity, PDO::PARAM_INT);
    $stmt->bindValue(":sort_order", $sort_order, PDO::PARAM_INT);

    return $stmt->execute();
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
    ?string $image_url,
    float $cost,
    int $preparation_time,
    string $tags,
    int $stock_quantity,
    int $sort_order
) {
    $query = "UPDATE menu_items
              SET item_name = :name, item_description = :description, item_price = :price,
                  item_available = :available, category_id = :category_id, item_image = :image_url,
                  item_cost = :cost, preparation_time = :preparation_time, item_tags = :tags,
                  stock_quantity = :stock_quantity, sort_order = :sort_order
              WHERE item_id = :id";

    $stmt = $pdo->prepare($query);
    $stmt->bindValue(":id", $id, PDO::PARAM_INT);
    $stmt->bindValue(":name", $name, PDO::PARAM_STR);
    $stmt->bindValue(":description", $description, PDO::PARAM_STR);
    $stmt->bindValue(":price", $price, PDO::PARAM_STR);
    $stmt->bindValue(":available", $available, PDO::PARAM_INT);
    $stmt->bindValue(":category_id", $category_id, PDO::PARAM_INT);
    $stmt->bindValue(":image_url", $image_url, PDO::PARAM_STR);
    $stmt->bindValue(":cost", $cost, PDO::PARAM_STR);
    $stmt->bindValue(":preparation_time", $preparation_time, PDO::PARAM_INT);
    $stmt->bindValue(":tags", $tags, PDO::PARAM_STR);
    $stmt->bindValue(":stock_quantity", $stock_quantity, PDO::PARAM_INT);
    $stmt->bindValue(":sort_order", $sort_order, PDO::PARAM_INT);

    return $stmt->execute();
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
        echo json_encode(["error" => "Veritabanı hatası: " . $errorInfo[2]]);
        return false;
    }

    return true;
}
