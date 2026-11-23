<?php

require_once __DIR__ . "/../includes/config_auth.inc.php";
$active_tab = 'menu';
$page_script = 'sort_items.js';
require __DIR__ . "/../includes/partials/admin_header.php";
?>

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

<?php require __DIR__ . "/../includes/partials/admin_footer.php"; ?>
