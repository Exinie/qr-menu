<?php
require_once __DIR__ . "/session.php";
require_once __DIR__ . "/db.php";

$require_admin = $require_admin ?? true;
$script_name = $_SERVER["SCRIPT_NAME"] ?? "";
$accept_header = $_SERVER["HTTP_ACCEPT"] ?? "";
$is_api = isset($_SERVER["HTTP_X_CSRF_TOKEN"])
    || (str_starts_with($script_name, "/api/") && !str_contains($accept_header, "text/html"));

$reject_unauthenticated = static function () use ($is_api): never {
    session_unset();
    session_destroy();

    if ($is_api) {
        http_response_code(401);
        header("Content-Type: application/json");
        echo json_encode(["error" => "Oturumunuz sona erdi. Lütfen tekrar giriş yapın."]);
    } else {
        header("Location: /login");
    }
    exit;
};

// Kullanıcı oturumu kontrolü
if (!isset($_SESSION["user_id"])) {
    $reject_unauthenticated();
}

// IP ve User-Agent kontrolü
if (!isset($_SESSION["user_ip"]) || $_SESSION["user_ip"] !== ($_SERVER["REMOTE_ADDR"] ?? "") ||
    !isset($_SESSION["user_agent"]) || $_SESSION["user_agent"] !== ($_SERVER["HTTP_USER_AGENT"] ?? "")) {
    $reject_unauthenticated();
}

// Veritabanından güncel kullanıcı ve yetki durumunu doğrula
try {
    $auth_stmt = $pdo->prepare("SELECT username, isadmin FROM users WHERE id = :id");
    $auth_stmt->bindValue(":id", (int) $_SESSION["user_id"], PDO::PARAM_INT);
    $auth_stmt->execute();
    $auth_user = $auth_stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Database error in auth.php: " . $e->getMessage());
    http_response_code(500);
    if ($is_api) {
        header("Content-Type: application/json");
        echo json_encode(["error" => "Sunucu hatası oluştu. Lütfen daha sonra tekrar deneyin."]);
    } else {
        readfile(__DIR__ . "/../../public/errors/500.html");
    }
    exit;
}

if (!$auth_user) {
    $reject_unauthenticated();
}

$_SESSION["user_name"] = $auth_user["username"];
$_SESSION["isadmin"] = (int) $auth_user["isadmin"];

if ($require_admin && $_SESSION["isadmin"] !== 1) {
    if ($is_api) {
        http_response_code(403);
        header("Content-Type: application/json");
        echo json_encode(["error" => "Bu işlem için yetkiniz yok."]);
    } else {
        header("Location: /orders");
    }
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $csrf_token = $_SERVER["HTTP_X_CSRF_TOKEN"] ?? $_POST["csrf_token"] ?? "";

    if (empty($_SESSION["csrf_token"]) || !is_string($csrf_token) || !hash_equals($_SESSION["csrf_token"], $csrf_token)) {
        if ($is_api) {
            http_response_code(403);
            header("Content-Type: application/json");
            echo json_encode(["error" => "Güvenlik doğrulaması başarısız oldu. Sayfayı yenileyip tekrar deneyin."]);
        } else {
            $error_key = str_ends_with($script_name, "/users/update.php") ? "errors_euser" : "errors_cuser";
            $_SESSION[$error_key] = ["csrf" => "Güvenlik doğrulaması başarısız oldu. Lütfen tekrar deneyin."];
            $redirect_to = str_starts_with($script_name, "/api/users/") ? "/admin/users.php" : "/admin/";
            header("Location: " . $redirect_to);
        }
        exit;
    }
}

?>
