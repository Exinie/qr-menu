<?php

declare(strict_types=1);

// Sadece yetkisi olanlar bu sayfaya erişebilir. Bunun denetimi için config_auth.inc.php dosyası çağırılır.
require_once __DIR__ . "/../../../src/config/auth.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = (int) ($_POST['id'] ?? 0);
    $username = (string) ($_POST["username"] ?? "");
    $password = (string) ($_POST["password"] ?? "");
    $email = (string) ($_POST["email"] ?? "");
    $isadmin = (int) ($_POST['isadmin'] ?? 0);
    try {
        require_once __DIR__ . "/../../../src/config/db.php";
        require_once __DIR__ . "/../../../src/models/user.php";
        require_once __DIR__ . "/../../../src/validation.php";

        // ERROR HANDLERS
        $errors = []; // Errors will be collected here.
        $existing_user = get_user_by_id($pdo, $id);

        if (!$existing_user) {
            $errors["user_not_found"] = "Kullanıcı bulunamadı.";
        }
        if (is_username_empty($username)) {
            $errors["empty_input"] = "Tüm alanları doldurunuz";
        }
        if ($existing_user && $username !== '' && $username !== $existing_user["username"] && is_username_invalid($username)) {
            $errors["invalid_username"] = "Kullanıcı adı yalnızca harf, rakam ve alt çizgi (_) içerebilir.";
        }
        if ($password !== '' && is_password_invalid($password)) {
            $errors["invalid_password"] = "Şifre en az 6 karakter, en fazla 72 bayt olabilir.";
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
        
        require_once __DIR__ . "/../../../src/config/session.php";
        if ($errors) { 
            $_SESSION["errors_euser"] = $errors; 
            header("Location: /admin/users.php");
            die();
        }
        
        update_user($pdo, $id, $username, $password, $email, $isadmin);
        header("Location: /admin/users.php?euser=success");
        
        die();
    } catch (PDOException $e) {
        error_log("Database error in users/update.php: " . $e->getMessage());
        $_SESSION["errors_euser"] = ["db_error" => "Kullanıcı güncellenirken bir hata oluştu."];
        header("Location: /admin/users.php");
        die();
    }

} else {
    header ("Location: /");
    die();
}

?>
