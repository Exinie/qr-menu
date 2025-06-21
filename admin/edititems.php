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
    <script src="../static/admin/edititems.js"></script>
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
                <a class="nav-link" href="./">Ana Sayfa</a>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle active" aria-current="page" data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false">Menü</a>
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
        
        <!-- List categories, products etc --->
        <div class="container">
            <h2>Ürünleri Düzenle</h2>
            <br>
            
            <div class="row">
                <div class="col"> <!-- Category list --->
                    <div id="categoryContainer">

                    </div>
                </div>
                <div class="col"> <!-- Product list --->
                    <div id="productContainer">
                        <div class="alert alert-primary" role="alert">
                            Bir kategori seçin
                        </div>
                    </div>
                </div>
                <div class="col"> <!-- Edit product form --->
                    <div id="productEditForm" class="card p-3" style="display: none;">
                    <h4>Ürünü Düzenle</h4>
                    <div id="responseMessage"></div>
                    <form action="../api/eitem.inc.php" method="post" enctype="multipart/form-data" id="editProductForm">
                        <div class="mb-3">
                        <input hidden type="text" class="form-control" id="edititemtId" name="edititemtId">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Adı <span class="required">*</span></label>
                            <input type="text" class="form-control" id="edititemName" name="edititemName" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Açıklaması</label>
                            <textarea class="form-control" id="edititemDescription" name="edititemDescription"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Fiyatı <span class="required">*</span></label>
                            <input type="number" class="form-control" id="edititemPrice" name="edititemPrice" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Menü görünürlüğü</label>
                            <select class="form-control" id="edititemAvailable" name="edititemAvailable">
                                <option value="1">Görünür</option>
                                <option value="0">Gizli</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kategorisi <span class="required">*</span></label>
                            <select class="form-select" id="edititemCategoryId" aria-label="Kategori seçiniz" name="edititemCategoryId" required>
                                <!--- Categories will be listed here, value=ID and then name of the category --->
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Görsel</label>
                            <input type="file" class="form-control" id="edititemImage" name="edititemImage">
                            </div>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editimagePreviewModal">
                            Geçerli görseli görüntüle
                            </button>
                            <br><br>
                        <div class="mb-3">
                            <label class="form-label">Maliyeti</label>
                            <input type="text" class="form-control" id="edititemCost" name = "edititemCost">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Hazırlanma süresi (dakika)</label>
                            <input type="text" class="form-control" id="edititemPreparationTime" name="edititemPreparationTime">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Etiketler</label>
                            <input type="text" class="form-control" id="edititemTags" name="edititemTags">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Stok miktarı</label>
                            <input type="number" class="form-control" id="edititemStockQuantity" name="edititemStockQuantity">
                        </div>
                        <div class="mb-3">
                            <input hidden type="text" class="form-control" id="edititemShortOrder" name="edititemShortOrder">
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Kaydet</button>
                        <button id="deleteItemButton" class="btn btn-danger">Sil</button>
                    </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modals -->

        <!-- Product Image Preview Modal -->
        <div class="modal fade" id="editimagePreviewModal" tabindex="-1" aria-labelledby="editimagePreviewModal" aria-hidden="true">
            <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                <h1 class="modal-title fs-5" id="editimagePreviewModal">Ürünün görsel önizlemesi</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <img id="editimagePreview" style="width:100%; height:100%;">
                </div>
                <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kapat</button>
                </div>
            </div>
            </div>
        </div>
</body>
</html>