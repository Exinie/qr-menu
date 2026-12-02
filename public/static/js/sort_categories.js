(function () {
    const container = document.getElementById("categoryContainer");
    const saveButton = document.getElementById("saveSortOrderBtn");

    enableSorting(container);

    fetchCategories()
        .then(categories => {
            if (categories.length === 0) {
                container.innerHTML = `<div class="alert alert-warning" role="alert">Henüz kategori bulunmamaktadır.</div>`;
                return;
            }
            renderSortableList(container, categories.map(c => ({ id: c.category_id, html: escapeHTML(c.category_name) })));
        })
        .catch(() => {
            container.innerHTML = `<div class="alert alert-danger" role="alert">Kategoriler yüklenirken hata oluştu.</div>`;
        });

    saveButton.addEventListener("click", async () => {
        const categories = getSortOrder(container).map(row => ({ category_id: row.id, sort_order: row.sort_order }));
        if (categories.length === 0) return;

        try {
            await postJSON("/api/categories/sort.php", { categories });
            showSuccess("Sıralama kaydedildi.");
        } catch (error) {
            showError(error.message);
        }
    });
})();
