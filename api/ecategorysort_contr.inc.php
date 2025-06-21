<?php

declare(strict_types=1);

// Sadece yetkili kullanıcılar erişebilir.
require_once "../includes/config_auth.inc.php";

function is_product_name_empty(string $name): bool {
    return empty(trim($name));
}

function is_product_price_invalid($price): bool {
    return !is_numeric($price) || floatval($price) < 0;
}

function is_product_invalid($item_id): bool {
    return !is_numeric($item_id) || intval($item_id) <= 0;
}

function is_product_category_invalid($category_id): bool {
    return !is_numeric($category_id) || intval($category_id) <= 0;
}

function is_product_stock_invalid($stock_quantity): bool {
    return !is_numeric($stock_quantity) || intval($stock_quantity) < 0;
}

function is_product_preparation_time_invalid($preparation_time): bool {
    return !is_numeric($preparation_time) || intval($preparation_time) < 0;
}

function is_product_available_invalid($available): bool {
    return !in_array($available, [0, 1, "0", "1"], true);
}

?>
