<?php

declare(strict_types=1);
require_once __DIR__ . "/../../../src/config/auth.php";

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["success" => false, "error" => "Geçersiz istek."]);
    exit;
}

require_once __DIR__ . "/../../../src/config/db.php";
require_once __DIR__ . "/../../../src/models/category.php";

$id = (int) ($_POST["id"] ?? 0);

if (!get_category_by_id($pdo, $id)) {
    echo json_encode(["success" => false, "error" => "Kategori bulunamadı."]);
    exit;
}

hide_category($pdo, $id);
echo json_encode(["success" => true]);
