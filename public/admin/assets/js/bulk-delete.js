document.addEventListener("DOMContentLoaded", function () {
    // Global generic bulk delete handler
    document.addEventListener("change", function (e) {
        // 1. Master "Select All" Checkbox Logic
        if (e.target && e.target.id === "select-all-checkbox") {
            const rowCheckboxes = document.querySelectorAll(".row-checkbox");
            rowCheckboxes.forEach((cb) => {
                cb.checked = e.target.checked;
            });
            toggleBulkDeleteButton();
        }

        // 2. Individual Row Checkbox Logic
        if (e.target && e.target.classList.contains("row-checkbox")) {
            toggleBulkDeleteButton();

            // Agar koi ek row uncheck ho toh Master checkbox ko bhi uncheck kar dena
            const selectAllCheckbox = document.getElementById(
                "select-all-checkbox",
            );
            const allCheckboxes = document.querySelectorAll(".row-checkbox");
            const allChecked = document.querySelectorAll(
                ".row-checkbox:checked",
            );

            if (selectAllCheckbox) {
                selectAllCheckbox.checked =
                    allCheckboxes.length > 0 &&
                    allCheckboxes.length === allChecked.length;
            }
        }
    });

    function toggleBulkDeleteButton() {
        const bulkDeleteBtn = document.getElementById("bulk-delete-btn");
        if (!bulkDeleteBtn) return;

        const checkedCount = document.querySelectorAll(
            ".row-checkbox:checked",
        ).length;
        if (checkedCount > 0) {
            bulkDeleteBtn.style.display = "inline-block";
        } else {
            bulkDeleteBtn.style.display = "none";
        }
    }

    // 3. Bulk Delete Button Click (Modal Trigger)
    document.addEventListener("click", function (e) {
        const bulkDeleteBtn = e.target.closest("#bulk-delete-btn");
        if (!bulkDeleteBtn) return;

        const selectedIds = Array.from(
            document.querySelectorAll(".row-checkbox:checked"),
        ).map((cb) => cb.value);

        if (selectedIds.length === 0) return;

        const deleteCountBadge = document.getElementById("global-delete-count");
        if (deleteCountBadge) {
            deleteCountBadge.textContent = selectedIds.length;
        }

        const modalElement = document.getElementById("globalBulkDeleteModal");
        if (modalElement) {
            const globalModal = new bootstrap.Modal(modalElement);
            globalModal.show();
        }
    });

    // 4. Modal Confirm Delete Button Click (AJAX Request)
    document.addEventListener("click", function (e) {
        const confirmDeleteBtn = e.target.closest("#global-confirm-delete-btn");
        if (!confirmDeleteBtn) return;

        const selectedIds = Array.from(
            document.querySelectorAll(".row-checkbox:checked"),
        ).map((cb) => cb.value);

        if (selectedIds.length === 0) return;

        const bulkDeleteBtn = document.getElementById("bulk-delete-btn");
        if (!bulkDeleteBtn) return;

        const originalBtnText = confirmDeleteBtn.innerHTML;
        confirmDeleteBtn.disabled = true;
        confirmDeleteBtn.innerHTML =
            '<i class="fas fa-spinner fa-spin me-1"></i> Deleting...';

        const url = bulkDeleteBtn.getAttribute("data-url");
        const csrfToken = document
            .querySelector('meta[name="csrf-token"]')
            .getAttribute("content");

        fetch(url, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-Requested-With": "XMLHttpRequest",
                "X-CSRF-TOKEN": csrfToken,
            },
            body: JSON.stringify({ ids: selectedIds }),
        })
            .then((response) => response.json())
            .then((data) => {
                if (data.status === "success") {
                    location.reload();
                } else {
                    alert("Something went wrong!");
                    confirmDeleteBtn.disabled = false;
                    confirmDeleteBtn.innerHTML = originalBtnText;
                }
            })
            .catch((error) => {
                console.error("Bulk Delete Error:", error);
                alert("An error occurred while deleting.");
                confirmDeleteBtn.disabled = false;
                confirmDeleteBtn.innerHTML = originalBtnText;
            });
    });
});
