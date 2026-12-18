/**
 * Aplikasi Modular CRUD (PHP OOP) - Client Script
 */
document.addEventListener("DOMContentLoaded", function () {
    highlightActiveSidebarLink();
    bindDeleteConfirmations();
    initTableSearch();
    initFormEnhancements();
});

/**
 * Menandai tautan navigasi aktif berdasarkan URL saat ini
 */
function highlightActiveSidebarLink() {
    const currentPath = window.location.pathname.replace(/\/+$/, "");
    const links = document.querySelectorAll(".sidebar a, aside.sidebar a");

    links.forEach((link) => {
        const href = link.getAttribute("href");
        if (!href) return;

        const resolvedUrl = new URL(href, window.location.origin);
        const linkPath = resolvedUrl.pathname.replace(/\/+$/, "");

        if (linkPath && currentPath === linkPath) {
            link.classList.add("active");
            link.setAttribute("aria-current", "page");
        }
    });
}

/**
 * Konfirmasi hapus untuk tautan/tombol hapus
 */
function bindDeleteConfirmations() {
    document.addEventListener("click", function (event) {
        const target = event.target.closest("a.btn-delete, a[data-confirm], button[data-confirm]");
        if (!target) return;

        const message = target.getAttribute("data-confirm") || "Yakin ingin menghapus data ini?";
        if (!window.confirm(message)) {
            event.preventDefault();
        }
    });
}

/**
 * Menambahkan kotak pencarian otomatis di atas tabel data
 */
function initTableSearch() {
    const tables = document.querySelectorAll("table.data-table, main table, .content table");

    tables.forEach((table) => {
        const tbody = table.querySelector("tbody");
        if (!tbody) return;

        const rows = Array.from(tbody.querySelectorAll("tr"));
        if (rows.length === 0) return;

        // Hindari duplikasi toolbar jika sudah ada
        if (table.previousElementSibling && table.previousElementSibling.classList.contains("table-toolbar")) {
            return;
        }

        const toolbar = document.createElement("div");
        toolbar.className = "table-toolbar";

        const input = document.createElement("input");
        input.type = "search";
        input.className = "table-search";
        input.placeholder = "Cari data pada tabel...";
        input.setAttribute("aria-label", "Cari data pada tabel");

        const counter = document.createElement("span");
        counter.style.fontSize = "12.5px";
        counter.style.color = "#475569";

        const updateCounter = () => {
            const visibleCount = rows.filter((r) => r.style.display !== "none" && !r.querySelector("td[colspan]")).length;
            const totalCount = rows.filter((r) => !r.querySelector("td[colspan]")).length;
            if (totalCount > 0) {
                counter.textContent = `Menampilkan ${visibleCount} dari ${totalCount} data`;
            }
        };

        input.addEventListener("input", function () {
            const keyword = input.value.trim().toLowerCase();
            rows.forEach((row) => {
                if (row.querySelector("td[colspan]")) return;
                const text = row.textContent.toLowerCase();
                row.style.display = keyword === "" || text.includes(keyword) ? "" : "none";
            });
            updateCounter();
        });

        toolbar.appendChild(input);
        toolbar.appendChild(counter);
        table.parentNode.insertBefore(toolbar, table);
        updateCounter();
    });
}

/**
 * Validasi ringan & pencegahan double-submit pada form
 */
function initFormEnhancements() {
    const forms = document.querySelectorAll("form");

    forms.forEach((form) => {
        form.addEventListener("submit", function (event) {
            let firstInvalid = null;

            // Bersihkan pesan error lama
            form.querySelectorAll(".field-error").forEach((el) => el.remove());
            form.querySelectorAll(".is-invalid").forEach((el) => el.classList.remove("is-invalid"));

            // Cek input/select/textarea yang wajib diisi
            const requiredFields = form.querySelectorAll("input[required], select[required], textarea[required]");
            requiredFields.forEach((field) => {
                const val = (field.value || "").trim();
                if (val === "") {
                    field.classList.add("is-invalid");
                    const err = document.createElement("div");
                    err.className = "field-error";
                    err.textContent = "Kolom ini wajib diisi.";
                    field.insertAdjacentElement("afterend", err);
                    if (!firstInvalid) firstInvalid = field;
                }
            });

            if (firstInvalid) {
                event.preventDefault();
                firstInvalid.focus();
                return;
            }

            const submitBtn = form.querySelector('button[type="submit"], input[type="submit"]');
            if (submitBtn) {
                submitBtn.dataset.submitting = "1";
                setTimeout(() => {
                    submitBtn.disabled = true;
                }, 0);
            }
        });
    });
}