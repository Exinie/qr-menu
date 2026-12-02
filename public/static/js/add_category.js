(function () {
    const form = document.getElementById("addCategoryForm");

    form.addEventListener("submit", async (event) => {
        event.preventDefault();
        try {
            await postForm("/api/categories/create.php", form);
            showSuccess("Kategori başarıyla eklendi.");
        } catch (error) {
            showError(error.message);
        }
    });
})();
