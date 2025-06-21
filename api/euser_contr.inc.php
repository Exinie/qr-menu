<?php

declare(strict_types=1);

// Sadece yetkisi olanlar bu sayfaya erişebilir. Bunun denetimi için config_auth.inc.php dosyası çağırılır.
require_once "../includes/config_auth.inc.php";

function is_username_empty(string $username) {
    if (empty($username)) {
        return true;
    } else {
        return false;
    }
}
function is_password_empty(string $password) { 
    if (empty($password)) {
        return true;
    } else {
        return false;
    }
}
function is_isadmin_incorrect($isadmin) { 
    return !in_array($isadmin, [0, 1, "0", "1"], true);
}



function is_email_invalid(string $email) {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return true;
    } else {
        return false;
    }
}

function is_username_taken(object $pdo, int $id, string $username) {
    $query = "SELECT id FROM users WHERE username = :username AND id != :id";
    $stmt = $pdo->prepare($query);
    $stmt->bindValue(":username", $username, PDO::PARAM_STR);
    $stmt->bindValue(":id", $id, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC) ? true : false;
}

function is_email_taken(object $pdo, int $id, string $email) {
    $query = "SELECT id FROM users WHERE email = :email AND id != :id";
    $stmt = $pdo->prepare($query);
    $stmt->bindValue(":email", $email, PDO::PARAM_STR);
    $stmt->bindValue(":id", $id, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC) ? true : false;
}


?>