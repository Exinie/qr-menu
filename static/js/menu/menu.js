// Load categories on page load
document.addEventListener("DOMContentLoaded", function () {
    const categoryContainer = document.getElementById("categoryContainer");

    // Kategorileri yükle
    fetch("../api/get_categories.php")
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
            let html = '';
            data.forEach(category => {
                html += `
                    <button
                    class="nav-link ps-3 pe-4 category-btn"
                        data-category-id="${category.category_id}"
                    >
                        ${category.category_name}
                    </button>
                    `;
            });

            categoryContainer.innerHTML = html;

            // Kategori butonları yüklendikten sonra event listener ekle
            setupCategoryClickEvents();
        })
        .catch(error => {
            console.error("Kategorileri yüklerken hata oluştu:", error);
            categoryContainer.innerHTML = `<div class="alert alert-danger" role="alert">Kategoriler yüklenirken hata oluştu.</div>`;
        });

    function setupCategoryClickEvents() {
        const categoryButtons = document.querySelectorAll(".category-btn"); 
        const productContainer = document.getElementById("productContainer");

        categoryButtons.forEach(button => {
            button.addEventListener("click", function () {
                const categoryId = this.getAttribute("data-category-id");

                if (!categoryId || isNaN(categoryId)) {
                    console.warn("Geçersiz kategori ID:", categoryId);
                    return;
                }

                fetch(`../api/get_items_by_category.php?category_id=${encodeURIComponent(categoryId)}`)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error(`HTTP Hatası: ${response.status}`);
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.error) {
                            productContainer.innerHTML = `<div class="alert alert-danger" role="alert">${data.error}</div>`;
                            return;
                        }

                        if (!Array.isArray(data) || data.length === 0) {
                            productContainer.innerHTML = `<div class="alert alert-warning" role="alert">Bu kategoride ürün bulunmamaktadır.</div>`;
                            return;
                        }

                        let html = ``;
                        productContainer.innerHTML = html;
                        data.forEach(product => {
                            html += `
                                <div class="col" type="button" data-bs-toggle="modal" data-bs-target="#exampleModal"
                                data-product-id="${product.item_id}"
                                    data-product-name="${product.item_name}"
                                    data-product-description="${product.item_description}"
                                    data-product-price="${product.item_price}"                                    
                                    data-product-available="${product.item_available}"
                                    data-product-category-id="${product.category_id}"
                                    data-product-image="${product.item_image}"
                                    data-product-cost="${product.item_cost}"
                                    data-product-preparation-time ="${product.preparation_time}"
                                    data-product-tags="${product.item_tags}"
                                    data-product-stock-quantity="${product.stock_quantity}"
                                    data-product-sort-order="${product.sort_order}"
                                >
                                <div class="card shadow-sm">
                                    <img class="bd-placeholder-img card-img-top" src="${product.item_image}" role="img" preserveAspectRatio="xMidYMid slice" focusable="false">
                                <div class="card-body">
                                    <p class="card-text">${product.item_name}</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <strong>${product.item_price} TL</strong>
                                </div>
                                </div>
                                </div>
                                </div>
                            `;
                        });
                        html += `</div>`;

                        productContainer.innerHTML = html;
                    })
                    .catch(error => {
                        console.error("Ürünleri yüklerken hata oluştu:", error);
                        productContainer.innerHTML = `<div class="alert alert-danger" role="alert">Ürünler yüklenirken hata oluştu.</div>`;
                    });
            });
        });
    }
});


