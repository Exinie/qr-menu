// Kategorileri yükleyen fonksiyonu global olarak tanımla
function loadCategories() {
    const categoryContainer = document.getElementById("categoryContainer");
    let retryCount = 0;
    const maxRetries = 3;

    fetch("../api/categories/list.php")
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP Hatası: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.error) {
                categoryContainer.innerHTML = `<p class="text-danger">${data.error}</p>`;
                return;
            }

            if (!Array.isArray(data) || data.length === 0) {
                categoryContainer.innerHTML = `<p class="text-warning">Henüz kategori bulunmamaktadır.</p>`;
                return;
            }

            let html = `<div class="list-group">`;
            data.forEach(category => {
                html += `
                    <button
                        type="button"
                        class="list-group-item list-group-item-action category-btn" 
                        data-category-id="${category.category_id}"
                        data-category-name="${category.category_name}"
                        data-category-description="${category.category_description}"
                        data-category-available="${category.category_available}"
                        data-category-sort-order="${category.sort_order}"
                    >
                        ${category.category_name}
                    </button>`;
            });
            html += `</div>`;

            categoryContainer.innerHTML = html;
            setupCategoryClickEvents();
        })
        .catch(error => {
            console.error("Kategorileri yüklerken hata oluştu:", error);
            if (retryCount < maxRetries) {
                retryCount++;
                console.warn(`Tekrar deneme: ${retryCount}`);
                setTimeout(loadCategories, 1000); // 1 saniye bekleyip tekrar dene
            } else {
                categoryContainer.innerHTML = `<div class="alert alert-danger" role="alert">Kategoriler yüklenirken hata oluştu.</div>`;
            }
        });
}

// Sayfa yüklendiğinde kategorileri yükle
document.addEventListener("DOMContentLoaded", function () {
    loadCategories();
});

// Kategori tıklama olaylarını ekleyen fonksiyon
function setupCategoryClickEvents() {
    document.querySelectorAll(".category-btn").forEach(button => {
        button.addEventListener("click", function () {
            // Butondaki veri-özniteliklerini oku
            const categoryId = this.getAttribute("data-category-id");
            const categoryName = this.getAttribute("data-category-name");
            const categoryDescription = this.getAttribute("data-category-description");
            const categoryAvailable = this.getAttribute("data-category-available");

            // Form alanlarına değerleri aktar
            document.getElementById("editcategoryId").value = categoryId;
            document.getElementById("editcategoryName").value = categoryName;
            document.getElementById("editcategoryDescription").value = categoryDescription;
            document.getElementById("editcategoryAvailable").value = categoryAvailable;

            // Formu görünür yap
            document.getElementById("categoryEditForm").style.display = "block";
        });
    });
}

// Kategori düzenleme formu işlemleri
document.addEventListener("DOMContentLoaded", function () {
    const editCategoryForm = document.getElementById("editCategoryForm");
    const responseMessage = document.getElementById("responseMessage");

    if (!editCategoryForm) {
        console.error("Form elementi bulunamadı!");
        return;
    }

    editCategoryForm.addEventListener("submit", function (event) {
        event.preventDefault(); // Formun normal submit işlemini engelle

        const formData = new FormData(editCategoryForm); // Form verilerini al

        // FormData içeriğini konsola yazdır
        for (let [key, value] of formData.entries()) {
            console.log(key, value);
        }

        // API'ye veriyi gönder
        fetch("../api/categories/update.php", {
            method: "POST",
            body: formData,
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP Hatası: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log("JSON yanıtı:", data); // JSON yanıtı alındı mı?
            responseMessage.innerHTML = `<div class="alert alert-success" role="alert">Kategori başarıyla güncellendi</div>`;
            loadCategories(); // Başarıyla güncellendikten sonra kategorileri yeniden yükle
        })
        .catch(error => {
            console.error("Hata:", error); // Hata mesajını konsola yazdır
            responseMessage.innerHTML = `<div class="alert alert-danger" role="alert">İstek sırasında bir hata oluştu: ${error.message}</p>`;
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    });
});

// Delete category
document.addEventListener("DOMContentLoaded", function () {
    const deleteButton = document.getElementById("deleteCategoryButton");
    const responseMessage = document.getElementById("responseMessage");
    const productForm = document.getElementById("editCategoryForm");

    if (deleteButton) {
        deleteButton.addEventListener("click", function () {
            const confirmDelete = confirm("Bu kategoriyi silmek istediğinizden emin misiniz?");
            if (!confirmDelete) return;

            const categoryId = document.getElementById("editcategoryId").value;

            fetch("../api/categories/delete.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded",
                },
                body: `id=${encodeURIComponent(categoryId)}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    responseMessage.innerHTML = `<div class="alert alert-success" role="alert">Kategori başarıyla silindi.</div>`;
                    productForm.reset();
                    document.getElementById("categoryEditForm").style.display = "none";
                    loadCategories();
                } else {
                    responseMessage.innerHTML = `<div class="alert alert-danger" role="alert">Silme hatası: ${data.error}</div>`;
                }
                window.scrollTo({ top: 0, behavior: 'smooth' });
            })
            .catch(error => {
                console.error("Silme hatası:", error);
                responseMessage.innerHTML = `<div class="alert alert-danger" role="alert">İstek sırasında hata: ${error.message}</div>`;
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        });
    }
});
