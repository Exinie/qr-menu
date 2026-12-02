function escapeHTML(value) {
    return String(value ?? "")
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#39;");
}

function csrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.content ?? "";
}

async function api(url, options = {}) {
    if ((options.method ?? "GET").toUpperCase() === "POST") {
        options = { ...options, headers: { ...options.headers, "X-CSRF-Token": csrfToken() } };
    }

    const response = await fetch(url, options);

    let data = null;
    try {
        data = await response.json();
    } catch {
        if (response.ok) {
            throw new Error("Sunucudan geçersiz bir yanıt alındı.");
        }
    }

    if (data && (data.error || data.success === false)) {
        const error = data.error || "Bilinmeyen bir hata oluştu.";
        throw new Error(Array.isArray(error) ? error.join("\n") : error);
    }
    if (!response.ok) {
        throw new Error(`HTTP Hatası: ${response.status}`);
    }
    return data;
}

async function postForm(url, form) {
    const submitBtn = form.querySelector('button[type="submit"], input[type="submit"]');
    if (submitBtn) {
        submitBtn.disabled = true;
    }

    try {
        return await api(url, { method: "POST", body: new FormData(form) });
    } finally {
        if (submitBtn) {
            submitBtn.disabled = false;
        }
    }
}

function postJSON(url, payload) {
    return api(url, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(payload),
    });
}

function postId(url, id) {
    return api(url, {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `id=${encodeURIComponent(id)}`,
    });
}

function showMessage(type, text) {
    const box = document.getElementById("responseMessage");
    if (!box) return;

    const alert = document.createElement("div");
    alert.className = `alert alert-${type}`;
    alert.setAttribute("role", "alert");
    alert.style.whiteSpace = "pre-line";
    alert.textContent = text;

    box.replaceChildren(alert);
    window.scrollTo({ top: 0, behavior: "smooth" });
}

const showSuccess = (text) => showMessage("success", text);
const showError = (text) => showMessage("danger", text);

function clearMessage() {
    document.getElementById("responseMessage")?.replaceChildren();
}

function fetchCategories() {
    return api("/api/categories/list.php");
}

function renderCategoryOptions(select, categories, placeholder = null) {
    if (categories.length === 0) {
        select.innerHTML = `<option value="" disabled selected>Henüz kategori bulunmamaktadır</option>`;
        return;
    }

    const first = placeholder ? `<option value="" selected>${escapeHTML(placeholder)}</option>` : "";
    select.innerHTML = first + categories
        .map(c => `<option value="${escapeHTML(c.category_id)}">${escapeHTML(c.category_name)}</option>`)
        .join("");
}

function renderSortableList(container, rows) {
    container.innerHTML = `<ul class="list-group sortable-list">` + rows.map(row => `
        <li class="list-group-item d-flex justify-content-between align-items-center" data-id="${escapeHTML(row.id)}">
            ${row.html}
            <div>
                <button type="button" class="btn btn-sm btn-outline-primary" data-move="up"><i class="fa-solid fa-up-long"></i></button>
                <button type="button" class="btn btn-sm btn-outline-secondary" data-move="down"><i class="fa-solid fa-down-long"></i></button>
            </div>
        </li>`).join("") + `</ul>`;
}

function enableSorting(container) {
    container.addEventListener("click", (event) => {
        const button = event.target.closest("[data-move]");
        if (!button) return;

        const row = button.closest("li");
        if (button.dataset.move === "up" && row.previousElementSibling) {
            row.parentNode.insertBefore(row, row.previousElementSibling);
        } else if (button.dataset.move === "down" && row.nextElementSibling) {
            row.parentNode.insertBefore(row.nextElementSibling, row);
        }
    });
}

function getSortOrder(container) {
    return [...container.querySelectorAll("li[data-id]")].map((row, index) => ({
        id: row.dataset.id,
        sort_order: index + 1,
    }));
}
