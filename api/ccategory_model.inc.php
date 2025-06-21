<?php

function add_category(
    object $pdo,
    string $name,
    string $description,
    int $available
) {
    $query = "INSERT INTO menu_categories
              (category_name, category_description, category_available)
              VALUES (:name, :description, :available);
              ";

    $stmt = $pdo->prepare($query);
    $stmt->bindValue(":name", $name, PDO::PARAM_STR);
    $stmt->bindValue(":description", $description, PDO::PARAM_STR);
    $stmt->bindValue(":available", $available, PDO::PARAM_INT);
    
    return $stmt->execute();
}

?>
