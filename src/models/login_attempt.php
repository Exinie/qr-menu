<?php

declare(strict_types=1);

const LOGIN_MAX_ATTEMPTS = 5;
const LOGIN_MAX_IP_ATTEMPTS = 20;
const LOGIN_WINDOW_MINUTES = 15;
const LOGIN_RETENTION_DAYS = 1;

function count_recent_login_attempts(PDO $pdo, string $ip, string $username): int {
    $query = "SELECT COUNT(*) FROM login_attempts
              WHERE ip = :ip AND username = :username AND attempted_at > NOW() - INTERVAL " . LOGIN_WINDOW_MINUTES . " MINUTE";
    $stmt = $pdo->prepare($query);
    $stmt->bindValue(":ip", $ip, PDO::PARAM_STR);
    $stmt->bindValue(":username", mb_substr($username, 0, 25), PDO::PARAM_STR);
    $stmt->execute();
    return (int) $stmt->fetchColumn();
}

function count_recent_ip_login_attempts(PDO $pdo, string $ip): int {
    $query = "SELECT COUNT(*) FROM login_attempts
              WHERE ip = :ip AND attempted_at > NOW() - INTERVAL " . LOGIN_WINDOW_MINUTES . " MINUTE";
    $stmt = $pdo->prepare($query);
    $stmt->bindValue(":ip", $ip, PDO::PARAM_STR);
    $stmt->execute();
    return (int) $stmt->fetchColumn();
}

function is_login_blocked(PDO $pdo, string $ip, string $username): bool {
    if ($username !== '' && count_recent_login_attempts($pdo, $ip, $username) >= LOGIN_MAX_ATTEMPTS) {
        return true;
    }

    return count_recent_ip_login_attempts($pdo, $ip) >= LOGIN_MAX_IP_ATTEMPTS;
}

function record_failed_login(PDO $pdo, string $ip, string $username): void {
    $stmt = $pdo->prepare("INSERT INTO login_attempts (ip, username) VALUES (:ip, :username)");
    $stmt->bindValue(":ip", $ip, PDO::PARAM_STR);
    $stmt->bindValue(":username", mb_substr($username, 0, 25), PDO::PARAM_STR);
    $stmt->execute();
}

function clear_login_attempts(PDO $pdo, string $ip, string $username): void {
    $stmt = $pdo->prepare(
        "DELETE FROM login_attempts
         WHERE ip = :ip
           AND (username = :username OR NOT EXISTS (SELECT 1 FROM users u WHERE u.username = login_attempts.username))"
    );
    $stmt->bindValue(":ip", $ip, PDO::PARAM_STR);
    $stmt->bindValue(":username", mb_substr($username, 0, 25), PDO::PARAM_STR);
    $stmt->execute();
}

function purge_old_login_attempts(PDO $pdo): void {
    $pdo->exec("DELETE FROM login_attempts WHERE attempted_at < NOW() - INTERVAL " . LOGIN_RETENTION_DAYS . " DAY");
}
