<?php

declare(strict_types=1);

function output_username() {
    if (isset($_SESSION["user_id"])) {
        echo htmlspecialchars($_SESSION["user_name"], ENT_QUOTES, 'UTF-8');
    } else {
        echo "NOTLOGGEDIN";
    }
}

function check_login_errors() {
    if (isset($_SESSION["errors_login"])) {
        $errors = $_SESSION["errors_login"];

        foreach ($errors as $error) {
            echo "<div class='alert alert-danger' role='alert'>" . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . "</div>";
        }

        unset($_SESSION["errors_login"]);  // Tüm sessionları değil sadece hata mesajlarını temizle
    } else if (isset($_GET["login"]) && $_GET["login"] === "success") {

    }
}
?>
