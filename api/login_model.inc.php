<?php

declare(strict_types=1);

function get_user(PDO $pdo, string $username): ?array {
    try {
        $query = "SELECT * FROM users WHERE username = :username";
        $stmt = $pdo->prepare($query);

        // SQL Injection için bindValue kullanımı
        $stmt->bindValue(":username", trim($username), PDO::PARAM_STR);
        $stmt->execute();

        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // XSS saldırılarını önlemek için veriyi temizle
        if ($result) {
            foreach ($result as $key => $value) {
                // Eğer değer bir metinse, htmlspecialchars uygulayalım
                if (is_string($value)) {
                    $result[$key] = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
                }
            }
        }

        return $result ?: null;
    } catch (PDOException $e) {
        error_log("Database error in get_user(): " . $e->getMessage());
        return null;
    }
}

?>
