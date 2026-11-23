<?php

require_once __DIR__ . "/../../src/config/auth.php";
$active_tab = 'home';
require __DIR__ . "/../../src/views/admin_header.php";
?>

        <div class="container">
            <div class="alert alert-primary" role="alert">
                <strong>Yönetim paneline hoş geldiniz!</strong> <br>
                Yukarıda ki seçeneklerden menü düzenleme işlemlerine erişebilir veya sistemin kullanıcı işlemlerini yapabilirsiniz.
            </div>
        </div>

        <!-- Modals -->

        <!-- No modal yet -->

<?php require __DIR__ . "/../../src/views/admin_footer.php"; ?>
