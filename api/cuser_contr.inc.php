<?php

declare(strict_types=1);

// Sadece yetkisi olanlar bu sayfaya erişebilir. Bunun denetimi için config_auth.inc.php dosyası çağırılır.
require_once "../includes/config_auth.inc.php";

function is_input_empty(string $username, string $password /*, string $email */) { // E-posta gereksinimi zorunlu tutulması için.
    if (empty($username) || empty($password) /* || empty($email)*/ ) { // E-posta gereksinimi zorunlu tutulması için.
        return true;
    } else {
        return false;
    }
}

function is_isadmin_incorrect(int $isadmin) { 
    if ($isadmin != 0 && $isadmin != 1) {
        return true; // isadmin değeri doğru gelmemiş.
    } else {
        return false;
    }
}

function is_email_invalid(string $email) {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return true;
    } else {
        return false;
    }
}

function is_username_taken(object $pdo, string $username) {
    if (get_username($pdo, $username)) {
        return true; // Username exist.
    } else {
        return false;
    }
}

function is_email_taken(object $pdo, string $email) {
    if  (get_email($pdo, $email)) {
        return true; // Email exist.
    } else {
        return false;
    }
}

function create_user(object $pdo, string $username, string $password, string $email, int $isadmin) {
    set_user($pdo, $username, $password, $email, $isadmin);
}

?>