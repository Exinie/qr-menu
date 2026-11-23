<?php

declare(strict_types=1);

// Sadece yetkisi olanlar bu sayfaya erişebilir. Bunun denetimi için config_auth.inc.php dosyası çağırılır.
require_once __DIR__ . "/../../includes/config_auth.inc.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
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

        if (is_input_empty($username, $password /*, $email*/ )) { // E-posta gereksinimi zorunlu tutulması için.
            $errors["empty_input"] = "Tüm alanları doldurunuz.";
        }
        /*if (is_email_invalid($email)) {
            $errors["invalid_email"] = "Geçersiz bir e-posta adresi girdiniz.";
        }*/
        if (is_username_taken($pdo, $username)) {
            $errors["taken_username"] = "Kullanıcı adı zaten mevcut.";
        }
        if (is_too_long($username, 25)) {
            $errors["long_username"] = "Kullanıcı adı en fazla 25 karakter olabilir.";
        }
        if (is_too_long($email, 32)) {
            $errors["long_email"] = "E-posta adresi en fazla 32 karakter olabilir.";
        }

        if (is_isadmin_incorrect($isadmin)){
            $errors["incorrect_authority_level"] = "Yetki seviyesi geçersiz.";
        }        

        if (is_email_taken($pdo, $email)) {
            $errors["taken_email"] = "E-posta adresi zaten mevcut.";
        }

        require_once __DIR__ . "/../../includes/config_session.inc.php";
        if ($errors) { 
            $_SESSION["errors_cuser"] = $errors;
            header("Location: /admin/users.php");
            die();
        }

        create_user($pdo, $username, $password, $email, $isadmin);
        header("Location: /admin/users.php?cuser=success");

        die();


    } catch (PDOException $e) {
        die("Query failed: " . $e->getMessage());
    }

} else {
    header ("Location: /");
    die();
}

?>