<?php

require_once __DIR__ . "/../../src/config/auth.php";
require_once __DIR__ . "/../../src/config/db.php";
require_once __DIR__ . "/../../src/models/user.php";
$active_tab = 'users';
$page_script = 'users.js';
require __DIR__ . "/../../src/views/admin_header.php";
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
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                <div class="modal-body">
                    <!-- Form alanları -->
                    
                        <div class="mb-3">
                            <label for="inputUsername" class="form-label">Kullanıcı adı</label>
                            <input type="text" class="form-control" id="inputUsername" maxlength="25" pattern="^[a-zA-Z0-9_]+$" required aria-describedby="usernameHelp" name="username">
                            <div class="form-text">Yalnızca harf, rakam ve alt çizgi (_) kullanabilirsiniz.</div>
                        </div>
                        <div class="mb-3">
                            <label for="inputPassword" class="form-label">Şifre</label>
                            <input type="password" class="form-control" id="inputPassword" minlength="6" maxlength="72" required name="password">
                        </div>
                        <div class="mb-3">
                            <label for="inputEmail" class="form-label">E-posta</label>
                            <input type="text" class="form-control" id="inputEmail" maxlength="32" name="email">
                        </div>
                        <div class="mb-3">
                        <label for="inputIsAdmin" class="form-label">Yetkisi</label>
                            <select class="form-control" id="inputIsAdmin" name="isadmin">
                                <option value="0">Personel</option>
                                <option value="1">Yönetici</option>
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
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                <div class="modal-header">
                <h5 class="modal-title" id="editUserModalLabel">Kullanıcı Düzenle</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Kapat"></button>
                </div>
                <div class="modal-body">
                <!-- Form alanları -->
                <input type="hidden" name="id" id="modalUserId">
                <div class="mb-3">
                    <label for="modalUsername" class="form-label">Kullanıcı Adı</label>
                    <input type="text" class="form-control" id="modalUsername" maxlength="25" required name="username">
                </div>
                <div class="mb-3">
                    <label for="modalEmail" class="form-label">Email</label>
                    <input type="email" class="form-control" id="modalEmail" maxlength="32" name="email">
                </div>
                <div class="mb-3">
                    <label for="modalPassword" class="form-label">Şifre</label>
                    <input type="password" class="form-control" id="modalPassword" minlength="6" maxlength="72" name="password">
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


<?php require __DIR__ . "/../../src/views/admin_footer.php"; ?>
