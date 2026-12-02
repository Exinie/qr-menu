<?php

require_once __DIR__ . "/../../../src/config/session.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: /");
    die();
}

if (!isset($_SESSION["user_id"])) {
    header("Location: /login");
    die();
}

if (
    empty($_SESSION["csrf_token"]) ||
    !isset($_POST["csrf_token"]) ||
    !is_string($_POST["csrf_token"]) ||
    !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
) {
    http_response_code(403);
    header("Refresh: 3; URL=/login");
    readfile(__DIR__ . "/../../errors/csrf.html");
    die();
}

session_unset();
session_destroy();

header("Location: /login");
die();

?>