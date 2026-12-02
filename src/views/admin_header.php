<?php

require_once __DIR__ . "/../config/auth.php";
require_once __DIR__ . "/helpers.php";

$active_tab = $active_tab ?? '';
$show_tabs = $show_tabs ?? true;
$page_title = $page_title ?? 'QR Menü - Yönetim Paneli';
$brand_href = ($_SESSION["isadmin"] ?? 0) === 1 ? '/admin/' : '/orders/';
$tab_class = fn(string $tab): string => $active_tab === $tab ? ' active" aria-current="page' : '';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION["csrf_token"] ?? '', ENT_QUOTES, 'UTF-8') ?>">
    <title><?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') ?></title>
    <link href="/static/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="/static/vendor/fontawesome/css/fontawesome.min.css" rel="stylesheet">
    <link href="/static/vendor/fontawesome/css/solid.min.css" rel="stylesheet">
    <link href="/static/css/admin.css" rel="stylesheet">
    <script src="/static/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="/static/js/admin.js" defer></script>
<?php if (!empty($page_script)): ?>
    <script src="/static/js/<?= htmlspecialchars($page_script, ENT_QUOTES, 'UTF-8') ?>" defer></script>
<?php endif; ?>
</head>
<body style="background-color: #e9ecef">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= $brand_href ?>">&nbsp;<?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') ?></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText" aria-controls="navbarText" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarText">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0"></ul>
                <li class="nav-item dropdown" style="color: white; list-style-type: none;">
                    <a class="nav-link" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <?php output_username(); ?>
                        <i class="fa-solid fa-user"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <form action="/api/auth/logout.php" method="post" class="m-0">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                <button type="submit" class="dropdown-item dropdown-logout-btn"><i class="fa-solid fa-right-from-bracket"></i> &nbsp;Oturumu Kapat</button>
                            </form>
                        </li>
                    </ul>
                </li>
            </div>
        </div>
    </nav>
    <br>

    <div class="container">
<?php if ($show_tabs): ?>
        <ul class="nav nav-underline">
            <li class="nav-item">
                <a class="nav-link<?= $tab_class('home') ?>" href="/admin/">Ana Sayfa</a>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle<?= $tab_class('menu') ?>" data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false">Menü</a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="/admin/add_item.php"><i class="fa-solid fa-plus"></i> &nbsp;Ürün Ekle</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="/admin/add_category.php"><i class="fa-solid fa-plus"></i> &nbsp;Kategori Ekle</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="/admin/edit_item.php"><i class="fa-solid fa-pen-to-square"></i> &nbsp;Ürünleri Düzenle</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="/admin/edit_category.php"><i class="fa-solid fa-pen-to-square"></i> &nbsp;Kategorileri Düzenle</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="/admin/sort_items.php"><i class="fa-solid fa-arrow-down-wide-short"></i> &nbsp;Ürünlerin Sırasını Ayarla</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="/admin/sort_categories.php"><i class="fa-solid fa-arrow-down-wide-short"></i> &nbsp;Kategorilerin Sırasını Ayarla</a></li>
                </ul>
            </li>
            <li class="nav-item">
                <a class="nav-link<?= $tab_class('users') ?>" href="/admin/users.php">Kullanıcılar</a>
            </li>
        </ul>
        <br>
<?php endif; ?>
