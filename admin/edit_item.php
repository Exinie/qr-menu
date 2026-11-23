<?php

require_once __DIR__ . "/../includes/config_auth.inc.php";
$active_tab = 'menu';
$page_script = 'edit_item.js';
require __DIR__ . "/../includes/partials/admin_header.php";
?>
        
        <!-- List categories, products etc --->
        <div class="container">
            <h2>Ürünleri Düzenle</h2>
            <br>
            <div id="responseMessage"></div>
            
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
                    <form action="../api/items/update.php" method="post" enctype="multipart/form-data" id="editProductForm">
                        <div class="mb-3">
                        <input hidden type="text" class="form-control" id="edititemtId" name="edititemtId">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Adı <span class="required">*</span></label>
                            <input type="text" class="form-control" id="edititemName" maxlength="64" name="edititemName" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Açıklaması</label>
                            <textarea class="form-control" id="edititemDescription" maxlength="256" name="edititemDescription"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Fiyatı <span class="required">*</span></label>
                            <input type="number" class="form-control" id="edititemPrice" step="0.01" min="0" name="edititemPrice" required>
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
                            <input type="text" class="form-control" id="edititemPreparationTime" maxlength="16" name="edititemPreparationTime">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Etiketler</label>
                            <input type="text" class="form-control" id="edititemTags" maxlength="128" name="edititemTags">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Stok miktarı</label>
                            <input type="number" class="form-control" id="edititemStockQuantity" name="edititemStockQuantity">
                        </div>
                        <div class="mb-3">
                            <input hidden type="text" class="form-control" id="edititemShortOrder" name="edititemShortOrder">
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Kaydet</button>
                        <button type="button" id="deleteItemButton" class="btn btn-danger">Sil</button>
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

<?php require __DIR__ . "/../includes/partials/admin_footer.php"; ?>
