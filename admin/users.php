<?php

require_once __DIR__ . "/../includes/config_auth.inc.php";
require_once __DIR__ . "/../includes/dbh.inc.php";
require_once __DIR__ . "/../includes/models/user.php";
$active_tab = 'users';
require __DIR__ . "/../includes/partials/admin_header.php";
?>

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
                <form action="../api/users/create.php" method="post" >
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
            <form id="editUserForm" method="post" action="../api/users/update.php">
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
    // Written by AI, it looks fine
    document.addEventListener('DOMContentLoaded', function () {
        var editUserModal = document.getElementById('editUserModal');
        editUserModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            // Get attribute of clicked button
            var userId = button.getAttribute('data-user-id');
            var username = button.getAttribute('data-username');
            var email = button.getAttribute('data-email');
            var isAdmin = button.getAttribute('data-isadmin');

            // Fill the form in the modal with the attributes we get
            document.getElementById('modalUserId').value = userId || "";
            document.getElementById('modalUsername').value = username || "";
            document.getElementById('modalEmail').value = email || "";
            document.getElementById('modalIsAdmin').value = isAdmin !== null ? isAdmin : "0";
        });
    });


    // Delete User
    document.getElementById("deleteUserButton").addEventListener("click", function () {
    if (!confirm("Bu kullanıcıyı silmek istediğinizden emin misiniz?")) {
        return;
    }

    let userId = document.getElementById("modalUserId").value;

    fetch("../api/users/delete.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "id=" + encodeURIComponent(userId)
    })
    .then(response => response.text()) // Gelen URI de ki verileri al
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

<?php require __DIR__ . "/../includes/partials/admin_footer.php"; ?>
