document.addEventListener("DOMContentLoaded", function () {
    const editProductForm = document.getElementById("addCategoryForm");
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
        fetch("../api/categories/create.php", {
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
                responseMessage.innerHTML = `<div class="alert alert-success" role="alert">Kategori başarıyla eklendi</div>`;
                window.scrollTo({ top: 0, behavior: 'smooth' });
            })
            .catch(error => {
                console.error("Hata:", error); // Hata mesajını konsola yazdır
                responseMessage.innerHTML = `<div class="alert alert-danger" role="alert">İstek sırasında bir hata oluştu: ${error.message}</p>`;
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
    });
});