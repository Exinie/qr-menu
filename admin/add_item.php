<?php

require_once __DIR__ . "/../includes/config_auth.inc.php";
$active_tab = 'menu';
$page_script = 'add_item.js';
require __DIR__ . "/../includes/partials/admin_header.php";
?>

        <div class="container">
            <div class="card p-3">
            <h4>Ürün Ekle</h4>
                <div id="responseMessage"></div>
                    <form action="../api/items/create.php" method="post" enctype="multipart/form-data" id="addProductForm">
                    <div class="mb-3">
                    <input hidden type="text" class="form-control" id="itemtId" name="itemtId">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Adı <span class="required">*</span></label>
                            <input type="text" class="form-control" id="itemName" maxlength="64" name="itemName" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Açıklaması</label>
                            <textarea class="form-control" id="itemDescription" maxlength="256" name="itemDescription"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Fiyatı <span class="required">*</span></label>
                            <input type="number" class="form-control" id="itemPrice" step="0.01" min="0" name="itemPrice" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Menü görünürlüğü</label>
                            <select class="form-control" id="itemAvailable" name="itemAvailable">
                                <option value="1">Görünür</option>
                                <option value="0">Gizli</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kategorisi <span class="required">*</span></label>
                            <select class="form-select" id="categorySelectInput" aria-label="Kategori seçiniz" name="itemCategoryId" require>
                                <!--- Categories will be listed here, value=ID and then name of the category --->
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Görsel</label>
                            <input type="file" class="form-control" id="itemImage" name="itemImage">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Maliyeti</label>
                            <input type="text" class="form-control" id="itemCost" name = "itemCost">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Hazırlanma süresi (dakika)</label>
                            <input type="text" class="form-control" id="itemPreparationTime" maxlength="16" name="itemPreparationTime">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Etiketler</label>
                            <input type="text" class="form-control" id="itemTags" maxlength="128" name="itemTags">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Stok miktarı</label>
                            <input type="number" class="form-control" id="itemStockQuantity" name="itemStockQuantity">
                        </div>
                        <div class="mb-3">
                            <input hidden type="text" class="form-control" id="itemShortOrder" name="itemShortOrder">
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Ekle</button>
                    </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modals -->

        <!-- No modal yet -->

<?php require __DIR__ . "/../includes/partials/admin_footer.php"; ?>
