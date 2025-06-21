// Admin index / edit menu page

// Pull category ID from edit form then use that ID to reload products list
function reloadProducts() {
    const productContainer = document.getElementById("productContainer");

    const categoryId = parseInt(document.getElementById("edititemCategoryId").value);

            if (!categoryId || isNaN(categoryId)) {
                console.warn("Geçersiz kategori ID:", categoryId);
                return;
            }

            fetch(`../api/admin_get_items_by_category.php?category_id=${encodeURIComponent(categoryId)}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP Hatası: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.error) {
                        productContainer.innerHTML = `<p class="text-danger">${data.error}</p>`;
                        return;
                    }

                    if (!Array.isArray(data) || data.length === 0) {
                        productContainer.innerHTML = `<div class="alert alert-warning" role="alert">Bu kategoride ürün bulunmamaktadır.</div>`;
                        return;
                    }

                    let html = `<div class="list-group">`;
                    data.forEach(product => {
                        html += `
                            <button
                                class="list-group-item list-group-item-action product-btn"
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
                                ${product.item_name}
                                <span style="float:right;">${product.item_price} TL </span>
                            </button>`;
                    });
                    html += `</div>`;

                    productContainer.innerHTML = html;
                })
                .catch(error => {
                    console.error("Ürünleri yüklerken hata oluştu:", error);
                    productContainer.innerHTML = `<div class="alert alert-danger" role="alert">Ürünler yüklenirken hata oluştu.</div>`;
                });
}


// Load categories on page load
document.addEventListener("DOMContentLoaded", function () {
    const categoryContainer = document.getElementById("categoryContainer");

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
                        data-category-sort-order="${category.sort_order}"
                    >
                        ${category.category_name}
                    </button>`;
            });
            html += `</div>`;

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

                fetch(`../api/admin_get_items_by_category.php?category_id=${encodeURIComponent(categoryId)}`)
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

                        let html = `<div class="list-group">`;
                        data.forEach(product => {
                            html += `
                                <button
                                    class="list-group-item list-group-item-action product-btn"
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
                                    ${product.item_name}
                                    <span style="float:right;"> ${product.item_price} TL </span>

                                </button>`;
                        });
                        html += `</div>`;

                        productContainer.innerHTML = html;
                    })
                    .catch(error => {
                        console.error("Ürünleri yüklerken hata oluştu:", error);
                        productContainer.innerHTML = `<div class="alert alert-danger" role="alert">Ürünler yüklenirken hata oluştu.</div>`;
                        window.scrollTo({ top: 0, behavior: 'smooth' });

                    });
            });
        });
    }
});


// Pull selected product info to the edit form
document.addEventListener("DOMContentLoaded", function () {
const productContainer = document.getElementById("productContainer");
const productEditForm = document.getElementById("productEditForm");

productContainer.addEventListener("click", function (event) {
    const item = event.target.closest(".list-group-item");
    if (!item) return;

    const itemId = item.getAttribute("data-product-id");
    const itemName = item.getAttribute("data-product-name");
    const itemDescription = item.getAttribute("data-product-description");
    const itemPrice = item.getAttribute("data-product-price");
    const itemAvailable = item.getAttribute("data-product-available");
    const itemCategoryId = item.getAttribute("data-product-category-id");
    const itemImage = item.getAttribute("data-product-image");
    const itemCost = item.getAttribute("data-product-cost");
    const itemPreparationTime = item.getAttribute("data-product-preparation-time");
    const itemTags = item.getAttribute("data-product-tags");
    const itemStockQuantity = item.getAttribute("data-product-stock-quantity");
    const itemShortOrder = item.getAttribute("data-product-sort-order");


    document.getElementById("edititemtId").value = itemId;
    document.getElementById("edititemName").value = itemName;
    document.getElementById("edititemDescription").value = itemDescription;
    document.getElementById("edititemPrice").value = itemPrice;
    document.getElementById("edititemAvailable").value = itemAvailable;
    document.getElementById("edititemCategoryId").value = itemCategoryId;
    document.getElementById("editimagePreview").src = itemImage;
    document.getElementById("edititemCost").value = itemCost;
    document.getElementById("edititemPreparationTime").value = itemPreparationTime;
    document.getElementById("edititemTags").value = itemTags;
    document.getElementById("edititemStockQuantity").value = itemStockQuantity;
    document.getElementById("edititemShortOrder").value = itemShortOrder;


    productEditForm.style.display = "block";
});
});

document.addEventListener("DOMContentLoaded", function () {
    const categorySelectInput = document.getElementById("edititemCategoryId");
    const responseMessage = document.getElementById("responseMessage");

    function fetchCategories(retryCount = 3, delay = 1000) {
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

                // Önceki seçenekleri temizle
                categorySelectInput.innerHTML = "";
                
                data.forEach(category => {
                    const option = document.createElement("option");
                    option.value = category.category_id;
                    option.textContent = category.category_name;
                    categorySelectInput.appendChild(option);
                });
            })
            .catch(error => {
                console.error("Kategorileri yüklerken hata oluştu, tekrar denenecek", error);

                // Eğer hala retry hakkı varsa belirli bir süre sonra tekrar dene
                if (retryCount > 0) {
                    console.warn(`Kategori yükleme başarısız. ${retryCount} tekrar hakkı kaldı. Yeniden denenecek...`);
                    setTimeout(() => fetchCategories(retryCount - 1, delay), delay);
                } else {
                    console.error("Kategori yükleme denemeleri başarısız oldu.");
                }
            });
    }

    fetchCategories();
});


// POST editProductForm to API then receive and print the response to responseMessage div
document.addEventListener("DOMContentLoaded", function () {
    const editProductForm = document.getElementById("editProductForm");
    const responseMessage = document.getElementById("responseMessage");

    if (!editProductForm) {
        console.error("Form elementi bulunamadı!");
        return;
    }

    editProductForm.addEventListener("submit", function (event) {
        event.preventDefault(); // Formun normal submit işlemini engelle

        const formData = new FormData(editProductForm); // Form verilerini al

        // FormData içeriğini konsola yazdır
        for (let [key, value] of formData.entries()) {
            console.log(key, value);
        }

        // API'ye veriyi gönder
        fetch("../api/eitem.inc.php", {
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
                responseMessage.innerHTML = `<div class="alert alert-success" role="alert">Güncelleme başarılı</div>`;
                reloadProducts();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            })
            .catch(error => {
                console.error("Hata:", error); // Hata mesajını konsola yazdır
                responseMessage.innerHTML = `<div class="alert alert-danger" role="alert">İstek sırasında bir hata oluştu: ${error.message}</p>`;
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
    });
});

// Delete product
document.addEventListener("DOMContentLoaded", function () {
    const deleteButton = document.getElementById("deleteItemButton");
    const responseMessage = document.getElementById("responseMessage");
    const productForm = document.getElementById("editProductForm");

    if (deleteButton) {
        deleteButton.addEventListener("click", function () {
            const confirmDelete = confirm("Bu ürünü silmek istediğinizden emin misiniz?");
            if (!confirmDelete) return;

            const itemId = document.getElementById("edititemtId").value;

            fetch("../api/ditem.inc.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded",
                },
                body: `id=${encodeURIComponent(itemId)}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    responseMessage.innerHTML = `<div class="alert alert-success" role="alert">Ürün başarıyla silindi.</div>`;
                    productForm.reset();
                    document.getElementById("productEditForm").style.display = "none";
                    reloadProducts();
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


