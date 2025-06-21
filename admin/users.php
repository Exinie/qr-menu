<?php

// Sadece yetkisi olanlar bu sayfaya erişebilir. Bunun denetimi için config_auth.inc.php dosyası çağırılır.
require_once "../includes/config_auth.inc.php";

require_once "../includes/dbh.inc.php";
require_once "../api/admin_model.inc.php";
require_once "../api/admin_view.inc.php";
require_once "../api/login_view.inc.php";

require_once "../api/cuser_view.inc.php";
require_once "../api/euser_view.inc.php";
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
    <div class="container">

    <ul class="nav nav-underline">
            <li class="nav-item">
                <a class="nav-link" href="./">Ana Sayfa</a>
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
                <a class="nav-link active" aria-current="page" href="./users.php">Kullanıcılar</a>
            </li>
        </ul>
        <br>

        <!-- İşlem butonları -->
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createUserModal">
            <i class="fa-solid fa-plus"></i> Kullanıcı Oluştur
        </button> <?php check_cuser_errors();  check_euser_errors(); ?> <br><br>
  
        <?php
        $users = get_all_users($pdo);
        render_users_table($users);
        ?>
        
        <!-- Modals -->
        <!-- Kullanıcı oluşturma modalı -->
        <div class="modal fade" id="createUserModal" tabindex="-1" aria-labelledby="createUserModal" aria-hidden="true">
            <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                <h1 class="modal-title fs-5" id="createUserModal">Yeni Kullanıcı Oluştur</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="../api/cuser.inc.php" method="post" >
                <div class="modal-body">
                    <!-- Form alanları -->
                    
                        <div class="mb-3">
                            <label for="inputUsername" class="form-label">Kullanıcı adı</label>
                            <input type="text" class="form-control" id="inputUsername" aria-describedby="usernameHelp" name="username">
                        </div>
                        <div class="mb-3">
                            <label for="inputPassword" class="form-label">Şifre</label>
                            <input type="password" class="form-control" id="inputPassword" name="password">
                        </div>
                        <div class="mb-3">
                            <label for="inputEmail" class="form-label">E-posta</label>
                            <input type="text" class="form-control" id="inputEmail" name="email">
                        </div>
                        <div class="mb-3">
                        <label for="inputIsAdmin" class="form-label">Yetkisi</label>
                            <select class="form-control" id="inputIsAdmin" name="isadmin">
                                <option value="0">Personel</option>
                                <option value="1">Yönetici</o:ption>
                            </select>
                        </div>
                </div>
                <div class="modal-footer">
                <button type="submit" class="btn btn-primary w-100">Oluştur</button>
                </div>
                </form>
            </div>
            </div>
        </div>

        <!-- Kullanıcı düzenleme modalı -->
        <div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
            <form id="editUserForm" method="post" action="../api/euser.inc.php">
                <div class="modal-header">
                <h5 class="modal-title" id="editUserModalLabel">Kullanıcı Düzenle</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Kapat"></button>
                </div>
                <div class="modal-body">
                <!-- Form alanları -->
                <input type="hidden" name="id" id="modalUserId">
                <div class="mb-3">
                    <label for="modalUsername" class="form-label">Kullanıcı Adı</label>
                    <input type="text" class="form-control" id="modalUsername" name="username">
                </div>
                <div class="mb-3">
                    <label for="modalEmail" class="form-label">Email</label>
                    <input type="email" class="form-control" id="modalEmail" name="email">
                </div>
                <div class="mb-3">
                    <label for="modalPassword" class="form-label">Şifre</label>
                    <input type="password" class="form-control" id="modalPassword" name="password">
                    <div class="form-text">Değiştirmek istemiyorsanız boş bırakın!</div>
                </div>
                <div class="mb-3">
                    <label for="modalIsAdmin" class="form-label">Yetkisi</label>
                    <select class="form-control" id="modalIsAdmin" name="isadmin">
                    <option value="0">Personel</option>
                    <option value="1">Yönetici</option>
                    </select>
                    <div class="form-text">
                        Personel: Siparişler sayfasını görüntüleyebilir <br>
                        Yönetici: Siparişler ve Yönetim Paneli sayfasını görüntüleyebilir
                    </div>
                </div>
                </div>
                <div class="modal-footer">
                <button type="button" class="btn btn-danger" id="deleteUserButton">Sil</button>
                <button type="submit" class="btn btn-primary">Kaydet</button>
                </div>
            </form>
            </div>
        </div>
    </div>

    <script>
    // AI ile yazıldı, kendi js bilgime göre düzgün olduğunu düşünmekteyim.
    document.addEventListener('DOMContentLoaded', function () {
        var editUserModal = document.getElementById('editUserModal');
        editUserModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            // Butonun data-özelliklerinden verileri alıyoruz:
            var userId = button.getAttribute('data-user-id');
            var username = button.getAttribute('data-username');
            var email = button.getAttribute('data-email');
            var isAdmin = button.getAttribute('data-isadmin');

            // Modal içindeki form alanlarını dolduruyoruz:
            document.getElementById('modalUserId').value = userId || "";
            document.getElementById('modalUsername').value = username || "";
            document.getElementById('modalEmail').value = email || "";
            document.getElementById('modalIsAdmin').value = isAdmin !== null ? isAdmin : "0";
        });
    });


    // Kullanıcı silme 
    document.getElementById("deleteUserButton").addEventListener("click", function () {
    if (!confirm("Bu kullanıcıyı silmek istediğinizden emin misiniz?")) {
        return;
    }

    let userId = document.getElementById("modalUserId").value;

    fetch("../api/duser.inc.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "id=" + encodeURIComponent(userId)
    })
    .then(response => response.text()) // Önce düz metin olarak al
    .then(text => {
        try {
            return JSON.parse(text); // Sonra JSON'a çevir
        } catch (error) {
            throw new Error("Sunucudan geçersiz JSON yanıtı alındı: " + text);
        }
    })
    .then(data => {
        if (data.success) {
            alert("Kullanıcı başarıyla silindi!");
            window.location.reload(); // Sayfayı yenile
        } else {
            alert("Silme işlemi başarısız: " + data.error);
        }
    })
    .catch(error => {
            alert("Bir hata oluştu: " + error.message);
        });
    });
    </script>

</body>
</html>