<?php

function get_username(object $pdo, string $username) {
    $query = "SELECT username FROM users WHERE username = :username";
    $stmt = $pdo->prepare($query); // Prevent SQL Injection, seperating query.
    $stmt->bindValue(":username", $username, PDO::PARAM_STR);
    $stmt->execute();

    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result;
}

function get_username_by_id(object $pdo, int $id) {
    $query = "SELECT username FROM users WHERE id = :id";
    $stmt = $pdo->prepare($query); // Prevent SQL Injection, seperating query.
    $stmt->bindValue(":id", $id, PDO::PARAM_INT);
    $stmt->execute();

    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result;
}


function get_email(object $pdo, string $email) {
    $query = "SELECT email FROM users WHERE email = :email";
    $stmt = $pdo->prepare($query); // Prevent SQL Injection, seperating query.
    $stmt->bindValue(":email", $email, PDO::PARAM_STR);
    $stmt->execute();

    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result;
}

function get_email_by_id(object $pdo, int $id) {
    $query = "SELECT email FROM users WHERE id = :id";
    $stmt = $pdo->prepare($query); // Prevent SQL Injection, seperating query.
    $stmt->bindValue(":id", $id, PDO::PARAM_INT);
    $stmt->execute();

    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result;
}

function update_user(object $pdo, int $id, string $username, ?string $password, string $email, int $isadmin) {
    if ($password) {
        $options = ['cost' => 14]; // Daha güçlü hashing maliyeti
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT, $options);

        $query = "UPDATE users SET username = :username, password = :password, email = :email, isadmin = :isadmin WHERE id = :id";
        $stmt = $pdo->prepare($query);
        $stmt->bindValue(":password", $hashedPassword, PDO::PARAM_STR);
    } else {
        $query = "UPDATE users SET username = :username, email = :email, isadmin = :isadmin WHERE id = :id";
        $stmt = $pdo->prepare($query);
    }

    $stmt->bindValue(":id", $id, PDO::PARAM_INT);
    $stmt->bindValue(":username", $username, PDO::PARAM_STR);
    $stmt->bindValue(":email", $email, PDO::PARAM_STR);
    $stmt->bindValue(":isadmin", $isadmin, PDO::PARAM_INT);

    $stmt->execute();
}

?>