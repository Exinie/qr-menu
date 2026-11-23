(function () {
    const listContainer = document.getElementById("categoryContainer");
    const editCard = document.getElementById("categoryEditForm");
    const form = document.getElementById("editCategoryForm");
    const deleteButton = document.getElementById("deleteCategoryButton");

    async function loadCategories() {
        try {
            const categories = await fetchCategories();
            if (categories.length === 0) {
                listContainer.innerHTML = `<div class="alert alert-warning" role="alert">Henüz kategori bulunmamaktadır.</div>`;
                return;
            }

            listContainer.innerHTML = `<div class="list-group">` + categories.map(c => `
                <button type="button" class="list-group-item list-group-item-action"
                    data-id="${c.category_id}"
                    data-name="${c.category_name}"
                    data-description="${c.category_description}"
                    data-available="${c.category_available}">
                    ${c.category_name}
                </button>`).join("") + `</div>`;
        } catch (error) {
            listContainer.innerHTML = `<div class="alert alert-danger" role="alert">Kategoriler yüklenirken hata oluştu.</div>`;
        }
    }

    listContainer.addEventListener("click", (event) => {
        const button = event.target.closest("[data-id]");
        if (!button) return;

        document.getElementById("editcategoryId").value = button.dataset.id;
        document.getElementById("editcategoryName").value = button.dataset.name;
        document.getElementById("editcategoryDescription").value = button.dataset.description;
        document.getElementById("editcategoryAvailable").value = button.dataset.available;

        clearMessage();
        editCard.style.display = "block";
    });

    form.addEventListener("submit", async (event) => {
        event.preventDefault();
        try {
            await postForm("/api/categories/update.php", form);
            showSuccess("Kategori başarıyla güncellendi.");
            loadCategories();
        } catch (error) {
            showError(error.message);
        }
    });

    deleteButton.addEventListener("click", async () => {
        if (!confirm("Bu kategoriyi silmek istediğinizden emin misiniz?")) return;

        try {
            await postId("/api/categories/delete.php", document.getElementById("editcategoryId").value);
            showSuccess("Kategori başarıyla silindi.");
            form.reset();
            editCard.style.display = "none";
            loadCategories();
        } catch (error) {
            showError(`Silme hatası: ${error.message}`);
        }
    });

    loadCategories();
})();
