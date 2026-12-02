(function () {
    const listContainer = document.getElementById("categoryContainer");
    const editCard = document.getElementById("categoryEditForm");
    const form = document.getElementById("editCategoryForm");
    const deleteButton = document.getElementById("deleteCategoryButton");

    const deleteModalElement = document.getElementById("deleteCategoryModal");
    const deleteModal = bootstrap.Modal.getOrCreateInstance(deleteModalElement);
    const deleteWarning = document.getElementById("deleteCategoryWarning");
    const expectedName = document.getElementById("deleteCategoryExpectedName");
    const confirmInput = document.getElementById("deleteCategoryConfirm");
    const confirmDeleteButton = document.getElementById("confirmDeleteCategoryButton");
    const hideButton = document.getElementById("hideCategoryButton");

    let selected = null;

    async function loadCategories() {
        try {
            const categories = await fetchCategories();
            if (categories.length === 0) {
                listContainer.innerHTML = `<div class="alert alert-warning" role="alert">Henüz kategori bulunmamaktadır.</div>`;
                return;
            }

            listContainer.innerHTML = `<div class="list-group">` + categories.map(c => `
                <button type="button" class="list-group-item list-group-item-action"
                    data-id="${escapeHTML(c.category_id)}"
                    data-name="${escapeHTML(c.category_name)}"
                    data-description="${escapeHTML(c.category_description)}"
                    data-available="${escapeHTML(c.category_available)}">
                    ${escapeHTML(c.category_name)}
                </button>`).join("") + `</div>`;
        } catch (error) {
            listContainer.innerHTML = `<div class="alert alert-danger" role="alert">Kategoriler yüklenirken hata oluştu.</div>`;
        }
    }

    function closeEditor() {
        form.reset();
        editCard.style.display = "none";
        selected = null;
    }

    function strong(text) {
        const element = document.createElement("strong");
        element.textContent = text;
        return element;
    }

    listContainer.addEventListener("click", (event) => {
        const button = event.target.closest("[data-id]");
        if (!button) return;

        selected = {
            id: button.dataset.id,
            name: button.dataset.name,
            available: button.dataset.available,
        };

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
            selected.name = document.getElementById("editcategoryName").value.trim();
            selected.available = document.getElementById("editcategoryAvailable").value;
            showSuccess("Kategori başarıyla güncellendi.");
            loadCategories();
        } catch (error) {
            showError(error.message);
        }
    });

    deleteButton.addEventListener("click", async () => {
        if (!selected) return;

        expectedName.textContent = selected.name;
        confirmInput.value = "";
        confirmDeleteButton.disabled = true;
        hideButton.disabled = selected.available === "0";
        hideButton.textContent = selected.available === "0" ? "Zaten gizli" : "Gizle";
        deleteWarning.textContent = "Kategorideki ürünler kontrol ediliyor...";
        deleteModal.show();

        try {
            const items = await api(`/api/items/list.php?category_id=${encodeURIComponent(selected.id)}`);
            if (items.length > 0) {
                deleteWarning.replaceChildren(strong(selected.name), " kategorisi ve içindeki ", strong(`${items.length} ürün`), " kalıcı olarak silinecek. Bu işlem geri alınamaz.");
            } else {
                deleteWarning.replaceChildren(strong(selected.name), " kategorisi kalıcı olarak silinecek. Bu işlem geri alınamaz.");
            }
        } catch (error) {
            deleteWarning.replaceChildren(strong(selected.name), " kategorisi ve içindeki tüm ürünler kalıcı olarak silinecek. Bu işlem geri alınamaz.");
        }
    });

    deleteModalElement.addEventListener("shown.bs.modal", () => confirmInput.focus());

    confirmInput.addEventListener("input", () => {
        confirmDeleteButton.disabled = !selected || confirmInput.value.trim() !== selected.name;
    });

    confirmDeleteButton.addEventListener("click", async () => {
        confirmDeleteButton.disabled = true;

        try {
            const result = await api("/api/categories/delete.php", {
                method: "POST",
                body: new URLSearchParams({ id: selected.id, confirm_name: confirmInput.value.trim() }),
            });
            deleteModal.hide();
            showSuccess(result.deleted_items > 0
                ? `Kategori ve içindeki ${result.deleted_items} ürün silindi.`
                : "Kategori silindi.");
            closeEditor();
            loadCategories();
        } catch (error) {
            deleteModal.hide();
            showError(`Silme hatası: ${error.message}`);
        }
    });

    hideButton.addEventListener("click", async () => {
        hideButton.disabled = true;

        try {
            await postId("/api/categories/hide.php", selected.id);
            deleteModal.hide();
            selected.available = "0";
            document.getElementById("editcategoryAvailable").value = "0";
            showSuccess("Kategori gizlendi. Menüde görünmeyecek, ürünleriyle birlikte saklanıyor.");
            loadCategories();
        } catch (error) {
            deleteModal.hide();
            showError(error.message);
        }
    });

    loadCategories();
})();
