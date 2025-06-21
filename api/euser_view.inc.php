<?php

// Sadece yetkisi olanlar bu sayfaya erişebilir. Bunun denetimi için config_auth.inc.php dosyası çağırılır.
require_once "../includes/config_auth.inc.php";

function check_euser_errors(){
    if (isset($_SESSION["errors_euser"])) {
        $errors = $_SESSION["errors_euser"];

        foreach ($errors as $error){
            echo "<span style='color: red;'>" . $error . "</span>&nbsp;&nbsp;";
        }

        unset($_SESSION["errors_euser"]);
    } else if (isset($_GET["euser"]) && $_GET["euser"] == "success") {
        echo "<br>";
        echo "<span style='color: green;'> Düzenleme başarılı </span>";

    }
}

?>