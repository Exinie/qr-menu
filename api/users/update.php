<?php

declare(strict_types=1);

// Sadece yetkisi olanlar bu sayfaya erişebilir. Bunun denetimi için config_auth.inc.php dosyası çağırılır.
require_once __DIR__ . "/../../includes/config_auth.inc.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = (int) ($_POST['id'] ?? 0);
    $username = (string) ($_POST["username"] ?? "");
    $password = (string) ($_POST["password"] ?? "");
    $email = (string) ($_POST["email"] ?? "");
    $isadmin = (int) ($_POST['isadmin'] ?? 0);
    try {
        require_once __DIR__ . "/../../includes/dbh.inc.php";
        require_once __DIR__ . "/../../includes/models/user.php";
        require_once __DIR__ . "/../../includes/validation.php";

        // ERROR HANDLERS
        $errors = []; // Errors will be collected here.

        if (is_username_empty($username)) {
            $errors["empty_input"] = "Tüm alanları doldurunuz";
        }
        
        if (is_username_taken($pdo, $username, $id)) {
            $errors["taken_username"] = "Kullanıcı adı zaten mevcut.";
        }
        if (is_too_long($username, 25)) {
            $errors["long_username"] = "Kullanıcı adı en fazla 25 karakter olabilir.";
        }
        if (is_too_long($email, 32)) {
            $errors["long_email"] = "E-posta adresi en fazla 32 karakter olabilir.";
        }

        if ($id === 1 && $isadmin !== 1) {
            $errors["restricted_user"] = "Bu kullanıcının yetkisi değiştirilemez.";
        }

        if (is_isadmin_incorrect($isadmin)){
            $errors["incorrect_authority_level"] = "Geçersiz yetki seviyesi.";
        }

        if (is_email_taken($pdo, $email, $id)) {
            $errors["taken_email"] = "E-posta adresi zaten mevcut.";
        }
        
        require_once __DIR__ . "/../../includes/config_session.inc.php";
        if ($errors) { 
            $_SESSION["errors_euser"] = $errors; 
            header("Location: /admin/users.php");
            die();
        }
        
        update_user($pdo, $id, $username, $password, $email, $isadmin);
        header("Location: /admin/users.php?euser=success");
        
        die();
    } catch (PDOException $e) {
        die("Query failed: " . $e->getMessage());
    }

} else {
    header ("Location: /");
    die();
}

?>
