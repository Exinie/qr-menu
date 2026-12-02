(function () {
    const categorySelect = document.getElementById("selectedCategoryId");
    const container = document.getElementById("productContainer");
    const saveButton = document.getElementById("saveSortOrderBtn");

    enableSorting(container);

    fetchCategories()
        .then(categories => renderCategoryOptions(categorySelect, categories, "Bir kategori seçin"))
        .catch(error => showError(`Kategoriler yüklenirken hata oluştu: ${error.message}`));

    categorySelect.addEventListener("change", async () => {
        const categoryId = categorySelect.value;
        if (!categoryId) {
            container.replaceChildren();
            return;
        }

        try {
            const products = await api(`/api/items/list.php?category_id=${encodeURIComponent(categoryId)}`);
            if (products.length === 0) {
                container.innerHTML = `<div class="alert alert-warning" role="alert">Bu kategoride ürün bulunmamaktadır.</div>`;
                return;
            }
            renderSortableList(container, products.map(p => ({
                id: p.item_id,
                html: `${escapeHTML(p.item_name)} <span class="ms-auto me-3">${escapeHTML(p.item_price)} TL</span>`,
            })));
        } catch (error) {
            container.innerHTML = `<div class="alert alert-danger" role="alert">Ürünler yüklenirken hata oluştu.</div>`;
        }
    });

    saveButton.addEventListener("click", async () => {
        const items = getSortOrder(container).map(row => ({ item_id: row.id, sort_order: row.sort_order }));
        if (items.length === 0) {
            showError("Önce bir kategori seçin.");
            return;
        }

        try {
            await postJSON("/api/items/sort.php", { items });
            showSuccess("Sıralama kaydedildi.");
        } catch (error) {
            showError(error.message);
        }
    });
})();
