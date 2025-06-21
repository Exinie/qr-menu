<?php

function update_category(
    object $pdo,
    int $id,
    string $name,
    string $description,
    int $available
) {
    $query = "UPDATE menu_categories 
              SET category_name = :name, category_description = :description, category_available = :available
              WHERE category_id = :id";

    $stmt = $pdo->prepare($query);
    $stmt->bindValue(":id", $id, PDO::PARAM_INT);
    $stmt->bindValue(":name", $name, PDO::PARAM_STR);
    $stmt->bindValue(":description", $description, PDO::PARAM_STR);
    $stmt->bindValue(":available", $available, PDO::PARAM_INT);
    
    return $stmt->execute();
}

?>
