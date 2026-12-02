<?php

function output_username() {
    if (isset($_SESSION["user_id"])) {
        echo htmlspecialchars($_SESSION["user_name"], ENT_QUOTES, 'UTF-8');
    } else {
        echo "NOTLOGGEDIN";
    }
}

function check_login_errors() {
    if (isset($_SESSION["errors_login"])) {
        foreach ($_SESSION["errors_login"] as $error) {
            echo "<div class='alert alert-danger' role='alert'>" . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . "</div>";
        }

        unset($_SESSION["errors_login"]);
    }
}

function check_cuser_errors() {
    if (isset($_SESSION["errors_cuser"])) {
        echo "<br>";

        foreach ($_SESSION["errors_cuser"] as $error) {
            echo "<span style='color: red;'>" . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . "</span>&nbsp;&nbsp;";
        }

        unset($_SESSION["errors_cuser"]);
    } else if (isset($_GET["cuser"]) && $_GET["cuser"] == "success") {
        echo "<br>";
        echo "<span style='color: green;'> Kullanıcı eklendi </span>";
    }
}

function check_euser_errors() {
    if (isset($_SESSION["errors_euser"])) {
        foreach ($_SESSION["errors_euser"] as $error) {
            echo "<span style='color: red;'>" . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . "</span>&nbsp;&nbsp;";
        }

        unset($_SESSION["errors_euser"]);
    } else if (isset($_GET["euser"]) && $_GET["euser"] == "success") {
        echo "<br>";
        echo "<span style='color: green;'> Düzenleme başarılı </span>";
    }
}

function render_users_table(array $users): void {
    ?>
    <table class="table table-striped">
        <thead class="table-dark">
            <tr>
                    <th>Kullanıcı Adı</th>
                    <th>E-posta</th>
                    <th >Yetki</th>
                    <th>Oluşturma Tarihi</th>
                    <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                    <td><?php echo htmlspecialchars($user['email'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($user['isadmin']) ? 'Yönetici' : 'Personel'; ?></td>
                    <td><?php echo htmlspecialchars($user['created_at']); ?></td>
                    <td>
                        <button
                            type="button"
                            class="btn btn-outline btn-sm btn-warning"
                            data-bs-toggle="modal"
                            data-bs-target="#editUserModal"
                            data-user-id="<?php echo htmlspecialchars($user['id']); ?>"
                            data-username="<?php echo htmlspecialchars($user['username']); ?>"
                            data-email="<?php echo htmlspecialchars($user['email'] ?? ''); ?>"
                            data-isadmin="<?php echo htmlspecialchars($user['isadmin'])?>"
                        >
                        <i class="fa fa-pencil"></i>
                        </button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php
}
