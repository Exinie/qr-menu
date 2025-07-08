<?php

declare(strict_types=1);

// YENİ FONKSİYON: ID'ye göre kategoriyi getirir (eski resmi bulmak için)
function get_category_by_id(object $pdo, int $id) {
    $query = "SELECT * FROM menu_categories WHERE category_id = :id";
    $stmt = $pdo->prepare($query);
    $stmt->bindValue(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// GÜNCELLENMİŞ FONKSİYON: Artık image_url'i de güncelliyor
function update_category(
    object $pdo,
    int $id,
    string $name,
    string $description,
    int $available,
    ?string $image_url // image_url parametresi eklendi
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