// List categorie names and ID in dropdown select form input
document.addEventListener("DOMContentLoaded", function () {
    const categorySelectInput = document.getElementById("categorySelectInput");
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

            let html = ``;
            data.forEach(category => {responseMessage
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
    const editProductForm = document.getElementById("addProductForm");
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
        fetch("../api/citem.inc.php", {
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
                responseMessage.innerHTML = `<div class="alert alert-success" role="alert">Ürün başarıyla eklendi</div>`;
                window.scrollTo({ top: 0, behavior: 'smooth' });
            })
            .catch(error => {
                console.error("Hata:", error); // Hata mesajını konsola yazdır
                responseMessage.innerHTML = `<div class="alert alert-danger" role="alert">İstek sırasında bir hata oluştu: ${error.message}</p>`;
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
    });
});