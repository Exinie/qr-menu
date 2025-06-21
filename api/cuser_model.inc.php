<?php

declare(strict_types=1);

// Sadece yetkisi olanlar bu sayfaya erişebilir. Bunun denetimi için config_auth.inc.php dosyası çağırılır.
require_once "../includes/config_auth.inc.php";

function get_username(object $pdo, string $username) {
    $query = "SELECT username FROM users WHERE username = :username";
    $stmt = $pdo->prepare($query); // Prevent SQL Injection, seperating query.
    $stmt->bindValue(":username", $username, PDO::PARAM_STR);
    $stmt->execute();

    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result;
}

function get_email(object $pdo, string $email) {
    $query = "SELECT username FROM users WHERE email = :email";
    $stmt = $pdo->prepare($query); // Prevent SQL Injection, seperating query.
    $stmt->bindValue(":email", $email, PDO::PARAM_STR);
    $stmt->execute();

    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result;
}

function set_user(object $pdo, string $username, string $password, string $email, int $isadmin){
    $query = "INSERT INTO users (username, password, email, isadmin) VALUES (:username, :password, :email, :isadmin)";
    $stmt = $pdo->prepare($query); // Prevent SQL Injection, seperating query.

    $options = [
        'cost' => 12 // Slows down brute forcing.
    ];
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT, $options);

    $stmt->bindValue(":username", $username, PDO::PARAM_STR);
    $stmt->bindValue(":password", $hashedPassword, PDO::PARAM_STR);
    $stmt->bindValue(":email", $email, PDO::PARAM_STR);
    $stmt->bindValue(":isadmin", $isadmin, PDO::PARAM_INT);
    $stmt->execute();
}