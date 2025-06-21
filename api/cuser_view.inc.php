<?php

declare(strict_types=1);

// Sadece yetkisi olanlar bu sayfaya erişebilir. Bunun denetimi için config_auth.inc.php dosyası çağırılır.
require_once "../includes/config_auth.inc.php";

function check_cuser_errors() {
    if (isset($_SESSION["errors_cuser"])) {
        $errors = $_SESSION["errors_cuser"];

        echo "<br>";

        foreach($errors as $error) {
            echo "<span style='color: red;'>" . $error . "</span>&nbsp;&nbsp;";
        }

        unset($_SESSION["errors_cuser"]);
    } else if (isset($_GET["cuser"]) && $_GET["cuser"] == "success") {
        echo "<br>";
        echo "<span style='color: green;'> Kullanıcı eklendi </span>";
    }
}

?>