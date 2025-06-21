document.addEventListener("DOMContentLoaded", function () {
    const categorySelectInput = document.getElementById("selectedCategoryId");
    const responseMessage = document.getElementById("responseMessage");

    // Kategorileri yükle
    fetch("../api/admin_get_categories.php")
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP Hatası: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.error) {
                categorySelectInput.innerHTML = `<p class="text-danger">${data.error}</p>`;
                return;
            }

            if (!Array.isArray(data) || data.length === 0) {
                categorySelectInput.innerHTML = `<p class="text-warning">Henüz kategori bulunmamaktadır.</p>`;
                return;
            }

            let html = `<option selected>Bir kategori seçin</option>`;
            data.forEach(category => {
                html += `
                    <option value="${category.category_id}">${category.category_name}</option>
                `;
            });
            html += `</div>`;

            categorySelectInput.innerHTML = html;
        })
        .catch(error => {
            console.error("Kategorileri yüklerken hata oluştu:", error);
            responseMessage.innerHTML = `<p class="text-danger" role="alert">Kategoriler yüklenirken hata oluştu.</div>`;
        });
});

document.addEventListener("DOMContentLoaded", function () {
    const categorySelect = document.getElementById("selectedCategoryId");
    const productContainer = document.getElementById("productContainer");
    const saveButton = document.getElementById("saveSortOrderBtn");

    categorySelect.addEventListener("change", function () {
        const categoryId = categorySelect.value;

        if (!categoryId) {
            console.warn("Geçersiz kategori ID:", categoryId);
            return;
        }

        fetch(`../api/admin_get_items_by_category.php?category_id=${encodeURIComponent(categoryId)}`)
            .then(response => response.json())
            .then(data => {
                if (!Array.isArray(data) || data.length === 0) {
                    productContainer.innerHTML = `<div class="alert alert-warning" role="alert">Bu kategoride ürün bulunmamaktadır.</div>`;
                    return;
                }

                let html = `<ul class="list-group">`;
                data.forEach(product => {
                    html += `
                        <li class="list-group-item d-flex justify-content-between align-items-center sortable-item" data-item-id="${product.item_id}" data-sort-order="${product.sort_order}">
                            ${product.item_name} <span>${product.item_price} TL</span>
                            <div>
                                <button class="btn btn-sm btn-outline-primary move-up"><i class="fa-solid fa-up-long"></i></button>
                                <button class="btn btn-sm btn-outline-secondary move-down"><i class="fa-solid fa-down-long"></i></button>
                            </div>
                        </li>`;
                });
                html += `</ul>`;
                productContainer.innerHTML = html;

                setupSortButtons();
            })
            .catch(error => {
                console.error("Ürünleri yüklerken hata oluştu:", error);
                productContainer.innerHTML = `<div class="alert alert-danger" role="alert">Ürünler yüklenirken hata oluştu.</div>`;
            });
    });

    function setupSortButtons() {
        document.querySelectorAll(".move-up").forEach(button => {
            button.addEventListener("click", function () {
                const item = this.closest("li");
                if (item.previousElementSibling) {
                    item.parentNode.insertBefore(item, item.previousElementSibling);
                }
            });
        });

        document.querySelectorAll(".move-down").forEach(button => {
            button.addEventListener("click", function () {
                const item = this.closest("li");
                if (item.nextElementSibling) {
                    item.parentNode.insertBefore(item.nextElementSibling, item);
                }
            });
        });
    }

    document.getElementById("saveSortOrderBtn").addEventListener("click", function () {
        const responseMessage = document.getElementById("responseMessage");
        let items = [];
        document.querySelectorAll(".sortable-item").forEach((el, index) => {
            items.push({
                item_id: el.dataset.itemId,
                sort_order: index + 1
            });
        });

        fetch("../api/eitemsort.inc.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({ items })
        })
        .then(response => response.json())
        .then(data => {
            console.log(data);
            responseMessage.innerHTML = `<div class="alert alert-success" role="alert">Güncelleme başarılı</div>`;
            window.scrollTo({ top: 0, behavior: 'smooth' });
        })
        .catch(error => console.error("Hata:", error));
    });
});

