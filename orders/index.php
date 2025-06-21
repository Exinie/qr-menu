<?php

/*  Bu sayfaya sadece giriş yapılı olanlar erişebilir.
    Session üzerinden bunun kontrolleri yapılır, eğer sağlanmazsa giriş sayfasına yönlendirilir.
*/
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: ../login");
    exit();
}

require_once "../api/login_view.inc.php";
require_once "../includes/dbh.inc.php";

?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Menü - Yönetim Paneli</title>
    <link href="../static/bootstrap-5.3.3/css/bootstrap.min.css" rel="stylesheet">
    <link href="../static/fontawesome-free-6.7.2/css/all.css" rel="stylesheet">
    <link href="../static/fontawesome-free-6.7.2/css/all.css" rel="stylesheet"/>
    <link href="../static/fontawesome-free-6.7.2/css/fontawesome.css" rel="stylesheet" />
    <link href="../static/fontawesome-free-6.7.2/css/brands.css" rel="stylesheet"/>
    <link href="../static/fontawesome-free-6.7.2/css/solid.css" rel="stylesheet"/>
    <link rel="stylesheet" href="../static/admin/admin.css">
    <script src="../static/bootstrap-5.3.3/js/bootstrap.bundle.min.js"></script>
    <script src="../static/admin/products.js"></script>
</head>
<body style="background-color: #e9ecef">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">&nbsp;QR Menü&nbsp - &nbspSiparişler</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText" aria-controls="navbarText" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarText">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="../admin">Yönetim Paneli</a>
                </li>
                </ul>
                <li class="nav-item dropdown" style="color: white; list-style-type: none;">
                    <a class="nav-link" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <?php output_username(); ?>
                    <i class="fa-solid fa-user"></i>
                    </a>
                <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item dropdown-logout-btn" href="../api/logout.inc.php">Oturumu Kapat</a></li>
                </ul>
                </li>
            </div>
        </div>
    </nav>
    <br>

    <!-- Option tabs -->    
    <div class="container">

        <div class="container">
            <div class="alert alert-primary" role="alert">
                <strong>Siparişler özelliği henüz hazır değil.</strong> <br>
                Yönetim paneline geri dönüp menü düzeni, kullanıcı yönetimi gibi işlemleri gerçekleştirebilirsiniz.
            </div>
        </div>

        <!-- Modals -->

</body>
</html>