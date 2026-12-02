<?php

require_once __DIR__ . "/../../src/config/auth.php";
$active_tab = 'menu';
$page_script = 'edit_category.js';
require __DIR__ . "/../../src/views/admin_header.php";
?>
        
        <!-- List categories, products etc --->
        <div class="container">
            <h2>Kategorileri Düzenle</h2>
            <br>
            <div id="responseMessage"></div>
            
            <div class="row">
                <div class="col"> <!-- Category list --->
                    <div id="categoryContainer">
                        
                    </div>
                </div>
                <div class="col"> <!-- Edit product form --->
                    <div id="categoryEditForm" class="card p-3" style="display: none;">
                    <h4>Kategoriyi Düzenle</h4>
                    <form action="../api/categories/update.php" method="post" enctype="multipart/form-data" id="editCategoryForm">
                        <div class="mb-3">
                            <input hidden type="text" class="form-control" id="editcategoryId" name="editcategoryId">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Adı <span class="required">*</span></label>
                            <input type="text" class="form-control" id="editcategoryName" maxlength="64" name="editcategoryName" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Açıklaması</label>
                            <textarea class="form-control" id="editcategoryDescription" maxlength="256" name="editcategoryDescription"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Menü görünürlüğü</label>
                            <select class="form-control" id="editcategoryAvailable" name="editcategoryAvailable">
                                <option value="1">Görünür</option>
                                <option value="0">Gizli</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Görsel</label>
                            <input type="file" class="form-control" id="editcategoryImage" name="editcategoryImage" accept="image/jpeg,image/png,image/webp,image/gif,image/avif,image/bmp">
                        </div>

                        <button type="submit" class="btn btn-primary">Kaydet</button>
                        <button type="button" id="deleteCategoryButton" class="btn btn-danger">Sil</button>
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

        <div class="modal fade" id="deleteCategoryModal" tabindex="-1" aria-labelledby="deleteCategoryModalLabel" aria-hidden="true">
            <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                <h1 class="modal-title fs-5" id="deleteCategoryModalLabel">Kategoriyi sil</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Kapat"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger" role="alert" id="deleteCategoryWarning"></div>
                    <p>Kategoriyi daha sonra kullanacaksanız silmek yerine gizleyebilirsiniz. Gizlenen kategori menüde görünmez ama ürünleriyle birlikte saklanır.</p>
                    <label for="deleteCategoryConfirm" class="form-label">Silmeyi onaylamak için <strong id="deleteCategoryExpectedName"></strong> yazın:</label>
                    <input type="text" class="form-control" id="deleteCategoryConfirm" autocomplete="off">
                </div>
                <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Vazgeç</button>
                <button type="button" class="btn btn-warning" id="hideCategoryButton">Gizle</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteCategoryButton" disabled>Kalıcı olarak sil</button>
                </div>
            </div>
            </div>
        </div>

<?php require __DIR__ . "/../../src/views/admin_footer.php"; ?>
