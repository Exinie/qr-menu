<?php

$require_admin = false;
require_once __DIR__ . "/../../src/config/auth.php";

$show_tabs = false;
$page_title = 'QR Menü - Siparişler';
require __DIR__ . "/../../src/views/admin_header.php";
?>

        <div class="container">
            <div class="alert alert-primary" role="alert">
                <strong>Sipariş paneli henüz aktif değil.</strong> <br>
            </div>
        </div>

<?php require __DIR__ . "/../../src/views/admin_footer.php"; ?>
