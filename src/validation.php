<?php

declare(strict_types=1);

function is_name_empty(string $name): bool {
    return empty(trim($name));
}

function is_price_invalid($price): bool {
    return !is_numeric($price) || floatval($price) < 0;
}

function is_category_id_invalid($category_id): bool {
    return !is_numeric($category_id) || intval($category_id) <= 0;
}

function is_stock_invalid($stock_quantity): bool {
    return !is_numeric($stock_quantity) || intval($stock_quantity) < 0;
}

function is_preparation_time_invalid($preparation_time): bool {
    return !is_numeric($preparation_time) || intval($preparation_time) < 0;
}

function is_available_invalid($available): bool {
    return !in_array($available, [0, 1, "0", "1"], true);
}

function is_input_empty(string $username, string $password): bool {
    return empty($username) || empty($password);
}

function is_username_empty(string $username): bool {
    return empty($username);
}

function is_isadmin_incorrect($isadmin): bool {
    return !in_array($isadmin, [0, 1, "0", "1"], true);
}

function is_email_invalid(string $email): bool {
    return !filter_var($email, FILTER_VALIDATE_EMAIL);
}

function is_too_long(string $value, int $max): bool {
    return mb_strlen($value) > $max;
}
