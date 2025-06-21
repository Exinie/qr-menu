<?php

// Sadece yetkisi olanlar bu sayfaya erişebilir. Bunun denetimi için config_auth.inc.php dosyası çağırılır.
require_once "../includes/config_auth.inc.php";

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
    <script src="../static/admin/edititemsorder.js"></script>
</head>
<body style="background-color: #e9ecef">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">&nbsp;QR Menü&nbsp - &nbspYönetim Paneli</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText" aria-controls="navbarText" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarText">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="../orders">Siparişler</a>
                </li>
                </ul>
                <li class="nav-item dropdown" style="color: white; list-style-type: none;">
                    <a class="nav-link" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <?php output_username(); ?>
                    <i class="fa-solid fa-user"></i>
                    </a>
                <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item dropdown-logout-btn" href="../api/logout.inc.php"><i class="fa-solid fa-right-from-bracket"></i> &nbspOturumu Kapat</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="#"><i class="fa-solid fa-circle-info"></i> &nbspQR Menü Hakkında</a></li>
                </ul>
                </li>
            </div>
        </div>
    </nav>
    <br>

    <!-- Option tabs -->    
    <div class="container">

    <ul class="nav nav-underline">
            <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="./">Ana Sayfa</a>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false">Menü</a>
                <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="./additem.php"><i class="fa-solid fa-plus"></i> &nbspÜrün Ekle</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="./addcategory.php"><i class="fa-solid fa-plus"></i> &nbspKategori Ekle</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="./edititems.php"><i class="fa-solid fa-pen-to-square"></i> &nbspÜrünleri Düzenle</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="./editcategories.php"><i class="fa-solid fa-pen-to-square"></i> &nbspKategorileri Düzenle</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="./edititemsorder.php"><i class="fa-solid fa-arrow-down-wide-short"></i> &nbspÜrünlerin Sırasını Ayarla</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="./editcategoriesorder.php"><i class="fa-solid fa-arrow-down-wide-short"></i> &nbspKategorilerin Sırasını Ayarla</a></li>
                </ul>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="./users.php">Kullanıcılar</a>
            </li>
        </ul>
        <br>

        <div class="container">
            <h4>Ürünlerin Sırasını Düzenle</h4>
            <div id="responseMessage"></div>
            <label class="form-label">Kategori seçin</label>
            <select class="form-select" id="selectedCategoryId" aria-label="Kategori seçiniz" name="selectedCategoryId">
                <!--- Categories will be listed here, value=ID and then name of the category --->
            </select>
            <br>
            <!-- İşlem butonları -->
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
                Değişiklikleri Kaydet
            </button>
            <br>
            <br>

            <div id="productContainer">
                
            </div>
        </div>

        <!--- Modals --->

        <!--- Apply changes prompt modal --->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Değişiklikleri kaydet</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Yapılan değişiklikler kaydedilsin mi?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Vazgeç</button>
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal" id="saveSortOrderBtn">Kaydet</button>
                </div>
                </div>
            </div>
        </div>
</body>
</html>