const apiBaseUrl = '../api'; // API lerin bulunduğu adres ("example.com/api + /categories" gibi kullanılacak) 

const categoriesSection = document.getElementById('categories-section');
const itemsSection = document.getElementById('items-section');
const categoriesListDiv = document.getElementById('categories-list');
const itemsListDiv = document.getElementById('items-list');
const categoryNameH2 = document.getElementById('category-name');
const backButton = document.getElementById('back-button');

const itemCache = {};

function decodeHTMLEntities(text) {
    if (!text) return "";
    const textArea = document.createElement('textarea');
    textArea.innerHTML = text;
    return textArea.value;
}

function escapeHTML(text) {
    const div = document.createElement('div');
    div.textContent = text ?? "";
    return div.innerHTML.replace(/"/g, "&quot;");
}

const safeName = (name) => escapeHTML(decodeHTMLEntities(name));

function getInitials(name) {
    if (!name) return '??';
    const cleanName = name.replace(/\s*\([^)]*\)/g, '').trim();
    const words = cleanName.split(' ');
    
    if (words.length > 1) {
        return (words[0][0] + words[words.length - 1][0]).toUpperCase();
    }
    if (cleanName) {
        return cleanName.substring(0, 2).toUpperCase();
    }
    return '??';
}

function getCategories() {
    fetch(`${apiBaseUrl}/menu/categories.php?t=${new Date().getTime()}`)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP hatası! Durum: ${response.status}`);
            }
            return response.json();
        })
        .then(categories => {
            categoriesListDiv.innerHTML = '';
            categories.forEach(category => {
                const categoryId = category.id;
                const col = document.createElement('div');
                col.className = 'col-6 col-md-4 col-lg-3';

                const imageHtml = category.image_url
                    ? `<img src="${escapeHTML(category.image_url)}" alt="${safeName(category.name)}">`
                    : `<div class="image-placeholder text-brand">${escapeHTML(getInitials(decodeHTMLEntities(category.name)))}</div>`;

                col.innerHTML = `
                    <div class="card h-100 shadow-sm text-decoration-none card-hover" style="cursor: pointer;">
                        <div class="card-img-top-container bg-brand-light">
                            ${imageHtml}
                        </div>
                        <div class="card-body text-center d-flex flex-column">
                            <h5 class="card-title text-brand fw-bold mt-auto">${safeName(category.name)}</h5>
                        </div>
                    </div>
                `;
                
                col.addEventListener('click', () => {
                    getItems(categoryId, category.name);
                });

                categoriesListDiv.appendChild(col);
            });
        })
        .catch(error => {
            categoriesListDiv.innerHTML = '<div class="alert alert-danger">Kategoriler yüklenirken hata oluştu.</div>';
            console.error('Hata:', error);
        });
}

function renderItems(itemsData) {
    itemsListDiv.innerHTML = '';
    let itemsArray = Array.isArray(itemsData) ? itemsData : [itemsData];

    if (itemsArray.length === 0 || itemsArray[0] === null) {
        itemsListDiv.innerHTML = '<div class="col-12"><p class="text-center">Bu kategoride henüz ürün bulunmuyor.</p></div>';
        return;
    }

    itemsArray.forEach(item => {
        const col = document.createElement('div');
        col.className = 'col-6 col-md-4 col-lg-3';

        const imageHtml = item.image_url 
            ? `<img src="${escapeHTML(item.image_url)}" alt="${safeName(item.name)}">`
            : `<div class="image-placeholder text-brand">${escapeHTML(getInitials(decodeHTMLEntities(item.name)))}</div>`;

        col.innerHTML = `
            <div class="card h-100 shadow-sm">
                <div class="card-img-top-container bg-brand-light">
                    ${imageHtml}
                </div>
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold">${safeName(item.name)}</h5>
                    <p class="card-text text-brand fw-bold fs-5 mt-auto text-end">${parseFloat(item.price).toFixed(2)} TL</p>
                </div>
            </div>
        `;
        itemsListDiv.appendChild(col);
    });
}

function getItems(id, name) {
    categoriesSection.style.display = 'none';
    itemsSection.style.display = 'block';
    categoryNameH2.innerText = decodeHTMLEntities(name);

    if (itemCache[id]) {
        renderItems(itemCache[id]);
        return;
    }

    itemsListDiv.innerHTML = `
        <div class="col-12 text-center p-5">
            <div class="spinner-border text-brand" role="status">
                <span class="visually-hidden">Yükleniyor...</span>
            </div>
        </div>
    `;
    
    fetch(`${apiBaseUrl}/menu/items.php?category_id=${id}&t=${new Date().getTime()}`)
        .then(response => {
            if (!response.ok) {
                if(response.status === 404){
                    throw new Error('Bu kategoride ürün bulunmuyor.');
                }
                throw new Error(`Sunucu hatası! Durum: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            itemCache[id] = data;
            renderItems(data);
        })
        .catch(error => {
            console.error('Ürünler alınırken hata:', error);
            itemsListDiv.innerHTML = `<div class="col-12"><div class="alert alert-info text-center">${escapeHTML(error.message)}</div></div>`;
        });
}

backButton.addEventListener('click', () => {
    itemsSection.style.display = 'none';
    categoriesSection.style.display = 'block';
});

document.addEventListener('DOMContentLoaded', () => {
    getCategories();
});