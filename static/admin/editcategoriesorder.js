document.addEventListener("DOMContentLoaded", function () {
    const categoryContainer = document.getElementById("categoryContainer");

    // Kategorileri yükle
    fetch("../api/admin_get_categories.php")
        .then(response => response.json())
        .then(data => {
            if (!Array.isArray(data) || data.length === 0) {
                categoryContainer.innerHTML = `<div class="alert alert-warning">Henüz kategori bulunmamaktadır.</div>`;
                return;
            }

            let html = `<ul class="list-group">`;
            data.forEach(category => {
                html += `
                    <li class="list-group-item d-flex justify-content-between align-items-center sortable-category" 
                        data-category-id="${category.category_id}" data-sort-order="${category.sort_order}">
                        ${category.category_name} 
                        <div>
                            <button class="btn btn-sm btn-outline-primary move-up"><i class="fa-solid fa-up-long"></i></button>
                            <button class="btn btn-sm btn-outline-secondary move-down"><i class="fa-solid fa-down-long"></i></button>
                        </div>
                    </li>`;
            });
            html += `</ul>`;

            categoryContainer.innerHTML = html;
            setupSortButtons();
        })
        .catch(error => {
            console.error("Kategorileri yüklerken hata oluştu:", error);
            categoryContainer.innerHTML = `<div class="alert alert-danger">Kategoriler yüklenirken hata oluştu.</div>`;
        });

    function setupSortButtons() {
        document.querySelectorAll(".move-up").forEach(button => {
            button.addEventListener("click", function () {
                const item = this.closest("li");
                if (item.previousElementSibling) {
                    item.parentNode.insertBefore(item, item.previousElementSibling);
                    updateSortOrder();
                }
            });
        });

        document.querySelectorAll(".move-down").forEach(button => {
            button.addEventListener("click", function () {
                const item = this.closest("li");
                if (item.nextElementSibling) {
                    item.parentNode.insertBefore(item.nextElementSibling, item);
                    updateSortOrder();
                }
            });
        });
    }

    function updateSortOrder() {
        document.querySelectorAll(".sortable-category").forEach((el, index) => {
            el.dataset.sortOrder = index + 1;
        });
    }

    document.getElementById("saveSortOrderBtn").addEventListener("click", function () {
        const responseMessage = document.getElementById("responseMessage");
        let categories = [];

        document.querySelectorAll(".sortable-category").forEach(el => {
            categories.push({
                category_id: el.dataset.categoryId,
                sort_order: parseInt(el.dataset.sortOrder, 10)
            });
        });

        console.log("Gönderilecek JSON:", JSON.stringify({ categories })); // Debug log

        fetch("../api/ecategorysort.inc.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({ categories })
        })
        .then(response => response.json())
        .then(data => {
            console.log(data);
            if (data.success) {
                responseMessage.innerHTML = `<div class="alert alert-success" role="alert">Güncelleme başarılı</div>`;
            } else {
                responseMessage.innerHTML = `<div class="alert alert-danger" role="alert">${data.error}</div>`;
            }
            window.scrollTo({ top: 0, behavior: 'smooth' });
        })
        .catch(error => console.error("Hata:", error));
    });
});
