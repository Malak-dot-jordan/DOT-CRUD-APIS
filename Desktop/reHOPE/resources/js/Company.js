import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

document.addEventListener("DOMContentLoaded", () => {

    // ---------------------------------------------------
    // 🔍 Search + Filters
    // ---------------------------------------------------
    const searchInput = document.querySelector(".search-input");
    const typeFilter = document.querySelectorAll(".filter-select")[0];
    const statusFilter = document.querySelectorAll(".filter-select")[1];
    const tableRows = document.querySelectorAll(".events-table tbody tr");

    function filterTable() {
        let searchValue = searchInput.value.toLowerCase();
        let typeValue = typeFilter.value.toLowerCase();
        let statusValue = statusFilter.value.toLowerCase();

        tableRows.forEach(row => {
            let title = row.children[1].textContent.toLowerCase();
            let type = row.children[2].textContent.toLowerCase();
            let status = row.children[4].textContent.toLowerCase();

            let matchesSearch = title.includes(searchValue) || type.includes(searchValue);
            let matchesType = (typeValue === "type") || type.includes(typeValue);
            let matchesStatus = (statusValue === "status") || status.includes(statusValue);

            row.style.display = (matchesSearch && matchesType && matchesStatus) ? "" : "none";
        });
    }

    if (searchInput) {
        searchInput.addEventListener("input", filterTable);
        typeFilter.addEventListener("change", filterTable);
        statusFilter.addEventListener("change", filterTable);
    }

    // ---------------------------------------------------
    // 🟩 Add Post Modal
    // ---------------------------------------------------
    const modal = document.getElementById('postModal');
    const openBtn = document.querySelector('.add-post-btn');
    const cancelBtn = document.getElementById('cancelModal');
    const saveBtn = document.getElementById('savePost');
    const errorBox = document.getElementById('errorMessage');

    function showError(message) {
        errorBox.textContent = message;
        errorBox.style.display = 'block';
    }

    // ---------------------------------------------------
    // 📅 تنسيق التاريخ (يوم-شهر-سنة فقط)
    // ---------------------------------------------------
    function formatDate(dateString) {
        const date = new Date(dateString);

        const day = String(date.getDate()).padStart(2, '0');
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const year = date.getFullYear();

        return `${day}-${month}-${year}`;
    }

    if (openBtn) {
        openBtn.addEventListener('click', () => {
            modal.style.display = 'flex';
            errorBox.style.display = 'none';
        });
    }

    if (cancelBtn) {
        cancelBtn.addEventListener('click', () => {
            modal.style.display = 'none';
            errorBox.style.display = 'none';
        });
    }

    // ---------------------------------------------------
    // ⏰ منع اختيار تاريخ قديم
    // ---------------------------------------------------
    const dateInput = document.getElementById('postDate');

    if (dateInput) {
        const now = new Date();
        now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
        dateInput.min = now.toISOString().slice(0, 16);
    }

    // ---------------------------------------------------
    // 💾 Save Event / Donation
    // ---------------------------------------------------
    if (saveBtn) {
        saveBtn.addEventListener('click', () => {

            errorBox.style.display = 'none';

            let title = document.getElementById('postTitle').value.trim();
            let type = document.getElementById('postType').value;
            let date = document.getElementById('postDate').value;

            if (title === "") {
                showError("Title is required");
                return;
            }

            if (date === "") {
                showError("Date is required");
                return;
            }

            fetch("/company/events/store", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document
                        .querySelector('meta[name="csrf-token"]')
                        .getAttribute('content')
                },
                body: JSON.stringify({
                    title: title,
                    type: type,
                    event_time: date
                })
            })
                .then(res => {
                    if (!res.ok) {
                        return res.json().then(err => { throw err; });
                    }
                    return res.json();
                })
                .then(data => {

                    if (!data.event) {
                        showError("Error saving event");
                        return;
                    }

                    let tbody = document.querySelector(".events-table tbody");

                    let newRow = `
                    <tr>
                        <td>${data.event.title}</td>
                        <td>${data.event.type}</td>
                        <td>${formatDate(data.event.event_time)}</td>
                        <td>
                            <span class="status-badge pending">Pending</span>
                        </td>
                    </tr>
                `;

                    tbody.insertAdjacentHTML("afterbegin", newRow);

                    // reset + close modal
                    modal.style.display = 'none';
                    document.getElementById('postTitle').value = "";
                    document.getElementById('postType').value = "Event";
                    document.getElementById('postDate').value = "";
                    errorBox.style.display = 'none';
                })
                .catch(err => {
                    showError(
                        err?.errors?.event_time?.[0] ||
                        err?.message ||
                        "Something went wrong"
                    );
                });
        });
    }

});
