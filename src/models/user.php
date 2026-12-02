<?php

declare(strict_types=1);

function get_user(PDO $pdo, string $username): ?array {
    try {
        $query = "SELECT * FROM users WHERE username = :username";
        $stmt = $pdo->prepare($query);
        $stmt->bindValue(":username", trim($username), PDO::PARAM_STR);
        $stmt->execute();

        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    } catch (PDOException $e) {
        error_log("Database error in get_user(): " . $e->getMessage());
        return null;
    }
}

function get_user_by_id(PDO $pdo, int $id): ?array {
    try {
        $stmt = $pdo->prepare("SELECT id, username, email, isadmin FROM users WHERE id = :id");
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();

        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    } catch (PDOException $e) {
        error_log("Database error in get_user_by_id(): " . $e->getMessage());
        return null;
    }
}

function get_all_users(PDO $pdo): array {
    try {
        $query = "SELECT id, username, email, isadmin, created_at FROM users";
        $stmt = $pdo->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    } catch (PDOException $e) {
        error_log("Database error in get_all_users(): " . $e->getMessage());
        return [];
    }
}

function is_username_taken(object $pdo, string $username, int $exclude_id = 0): bool {
    $query = "SELECT id FROM users WHERE username = :username AND id != :id";
    $stmt = $pdo->prepare($query);
    $stmt->bindValue(":username", $username, PDO::PARAM_STR);
    $stmt->bindValue(":id", $exclude_id, PDO::PARAM_INT);
    $stmt->execute();

    return (bool) $stmt->fetch(PDO::FETCH_ASSOC);
}

function is_email_taken(object $pdo, string $email, int $exclude_id = 0): bool {
    if ($email === '') {
        return false;
    }

    $query = "SELECT id FROM users WHERE email = :email AND id != :id";
    $stmt = $pdo->prepare($query);
    $stmt->bindValue(":email", $email, PDO::PARAM_STR);
    $stmt->bindValue(":id", $exclude_id, PDO::PARAM_INT);
    $stmt->execute();

    return (bool) $stmt->fetch(PDO::FETCH_ASSOC);
}

function create_user(object $pdo, string $username, string $password, string $email, int $isadmin) {
    $query = "INSERT INTO users (username, password, email, isadmin) VALUES (:username, :password, :email, :isadmin)";
    $stmt = $pdo->prepare($query);

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $stmt->bindValue(":username", $username, PDO::PARAM_STR);
    $stmt->bindValue(":password", $hashedPassword, PDO::PARAM_STR);
    bind_email($stmt, $email);
    $stmt->bindValue(":isadmin", $isadmin, PDO::PARAM_INT);
    $stmt->execute();
}

function update_user(object $pdo, int $id, string $username, ?string $password, string $email, int $isadmin) {
    if ($password) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $query = "UPDATE users SET username = :username, password = :password, email = :email, isadmin = :isadmin WHERE id = :id";
        $stmt = $pdo->prepare($query);
        $stmt->bindValue(":password", $hashedPassword, PDO::PARAM_STR);
    } else {
        $query = "UPDATE users SET username = :username, email = :email, isadmin = :isadmin WHERE id = :id";
        $stmt = $pdo->prepare($query);
    }

    $stmt->bindValue(":id", $id, PDO::PARAM_INT);
    $stmt->bindValue(":username", $username, PDO::PARAM_STR);
    bind_email($stmt, $email);
    $stmt->bindValue(":isadmin", $isadmin, PDO::PARAM_INT);

    $stmt->execute();
}

function bind_email(PDOStatement $stmt, string $email): void {
    if ($email === '') {
        $stmt->bindValue(":email", null, PDO::PARAM_NULL);
    } else {
        $stmt->bindValue(":email", $email, PDO::PARAM_STR);
    }
}
