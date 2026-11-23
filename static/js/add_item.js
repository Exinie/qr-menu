(function () {
    const form = document.getElementById("addProductForm");
    const categorySelect = document.getElementById("categorySelectInput");

    fetchCategories()
        .then(categories => renderCategoryOptions(categorySelect, categories))
        .catch(error => showError(`Kategoriler yüklenirken hata oluştu: ${error.message}`));

    form.addEventListener("submit", async (event) => {
        event.preventDefault();
        try {
            await postForm("/api/items/create.php", form);
            showSuccess("Ürün başarıyla eklendi.");
        } catch (error) {
            showError(error.message);
        }
    });
})();
