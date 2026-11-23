<?php

require_once __DIR__ . "/../includes/config_session.inc.php";
require_once __DIR__ . "/../includes/view.php";

if (isset($_SESSION["user_id"])) {
    session_regenerate_id(true);

    if ($_SESSION["isadmin"] == 1) {
        header("Location: ../admin");
        exit();
    } else {
        header("Location: ../orders");
        exit();
    }
}

?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Menü - Giriş Yap</title>
    <link href="../static/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex justify-content-center align-items-center vh-100 bg-dark">
    <div class="card p-4 shadow-lg" style="width: 24rem;">
        <div class="card-body">
            <h3 class="text-center mb-4">Sistem Girişi</h3>
            <form action="../api/auth/login.php" method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                <div class="mb-3">
                    <label for="inputUsername" class="form-label">Kullanıcı Adı</label>
                    <input type="text" class="form-control" id="inputUsername" name="username" 
                           required autocomplete="off" maxlength="50" pattern="^[a-zA-Z0-9_]+$">
                    <div class="form-text">Yönetici veya personel kullanıcı adınızı giriniz</div>
                </div>
                <div class="mb-3">
                    <label for="inputPassword" class="form-label">Şifre</label>
                    <input type="password" class="form-control" id="inputPassword" name="password"
                           required autocomplete="off" minlength="6" maxlength="255">
                </div>
                <button type="submit" class="btn btn-primary w-100">Giriş Yap</button>
            </form>
        </div>
    </div>

    <p class="text-light position-fixed bottom-0 end-0 m-3">1.0</p>

    <script src="../static/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
