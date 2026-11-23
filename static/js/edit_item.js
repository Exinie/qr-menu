(function () {
    const categoryContainer = document.getElementById("categoryContainer");
    const productContainer = document.getElementById("productContainer");
    const editCard = document.getElementById("productEditForm");
    const form = document.getElementById("editProductForm");
    const categorySelect = document.getElementById("edititemCategoryId");
    const deleteButton = document.getElementById("deleteItemButton");

    let currentCategoryId = null;

    async function loadCategories() {
        try {
            const categories = await fetchCategories();
            renderCategoryOptions(categorySelect, categories);

            if (categories.length === 0) {
                categoryContainer.innerHTML = `<div class="alert alert-warning" role="alert">Henüz kategori bulunmamaktadır.</div>`;
                return;
            }

            categoryContainer.innerHTML = `<div class="list-group">` + categories.map(c => `
                <button type="button" class="list-group-item list-group-item-action" data-id="${c.category_id}">
                    ${c.category_name}
                </button>`).join("") + `</div>`;
        } catch (error) {
            categoryContainer.innerHTML = `<div class="alert alert-danger" role="alert">Kategoriler yüklenirken hata oluştu.</div>`;
        }
    }

    async function loadProducts(categoryId) {
        try {
            const products = await api(`/api/items/list.php?category_id=${encodeURIComponent(categoryId)}`);
            if (products.length === 0) {
                productContainer.innerHTML = `<div class="alert alert-warning" role="alert">Bu kategoride ürün bulunmamaktadır.</div>`;
                return;
            }

            productContainer.innerHTML = `<div class="list-group">` + products.map(p => `
                <button type="button" class="list-group-item list-group-item-action"
                    data-id="${p.item_id}"
                    data-name="${p.item_name}"
                    data-description="${p.item_description}"
                    data-price="${p.item_price}"
                    data-available="${p.item_available}"
                    data-category-id="${p.category_id}"
                    data-image="${p.item_image}"
                    data-cost="${p.item_cost}"
                    data-preparation-time="${p.preparation_time}"
                    data-tags="${p.item_tags}"
                    data-stock-quantity="${p.stock_quantity}"
                    data-sort-order="${p.sort_order}">
                    ${p.item_name}
                    <span style="float:right;">${p.item_price} TL</span>
                </button>`).join("") + `</div>`;
        } catch (error) {
            productContainer.innerHTML = `<div class="alert alert-danger" role="alert">Ürünler yüklenirken hata oluştu.</div>`;
        }
    }

    categoryContainer.addEventListener("click", (event) => {
        const button = event.target.closest("[data-id]");
        if (!button) return;

        currentCategoryId = button.dataset.id;
        loadProducts(currentCategoryId);
    });

    productContainer.addEventListener("click", (event) => {
        const button = event.target.closest("[data-id]");
        if (!button) return;

        const d = button.dataset;
        document.getElementById("edititemtId").value = d.id;
        document.getElementById("edititemName").value = d.name;
        document.getElementById("edititemDescription").value = d.description;
        document.getElementById("edititemPrice").value = d.price;
        document.getElementById("edititemAvailable").value = d.available;
        categorySelect.value = d.categoryId;
        document.getElementById("editimagePreview").src = d.image;
        document.getElementById("edititemCost").value = d.cost;
        document.getElementById("edititemPreparationTime").value = d.preparationTime;
        document.getElementById("edititemTags").value = d.tags;
        document.getElementById("edititemStockQuantity").value = d.stockQuantity;
        document.getElementById("edititemShortOrder").value = d.sortOrder;

        clearMessage();
        editCard.style.display = "block";
    });

    form.addEventListener("submit", async (event) => {
        event.preventDefault();
        try {
            await postForm("/api/items/update.php", form);
            showSuccess("Ürün başarıyla güncellendi.");
            if (currentCategoryId) loadProducts(currentCategoryId);
        } catch (error) {
            showError(error.message);
        }
    });

    deleteButton.addEventListener("click", async () => {
        if (!confirm("Bu ürünü silmek istediğinizden emin misiniz?")) return;

        try {
            await postId("/api/items/delete.php", document.getElementById("edititemtId").value);
            showSuccess("Ürün başarıyla silindi.");
            form.reset();
            editCard.style.display = "none";
            if (currentCategoryId) loadProducts(currentCategoryId);
        } catch (error) {
            showError(`Silme hatası: ${error.message}`);
        }
    });

    loadCategories();
})();
