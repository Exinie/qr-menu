<?php

require_once __DIR__ . "/../includes/config_auth.inc.php";
$active_tab = 'menu';
$page_script = 'add_category.js';
require __DIR__ . "/../includes/partials/admin_header.php";
?>

        <div class="container">
            <div class="card p-3">
            <h4>Kategori Ekle</h4>
                <div id="responseMessage"></div>
                    <form action="../api/categories/create.php" method="post" enctype="multipart/form-data" id="addCategoryForm">
                        <div class="mb-3">
                            <label class="form-label">Adı <span class="required">*</span></label>
                            <input type="text" class="form-control" id="categoryName" maxlength="64" name="categoryName" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Açıklaması</label>
                            <textarea class="form-control" id="categoryDescription" maxlength="256" name="categoryDescription"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Menü görünürlüğü</label>
                            <select class="form-control" id="categoryAvailable" name="categoryAvailable">
                                <option value="1">Görünür</option>
                                <option value="0">Gizli</option>
                            </select>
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
