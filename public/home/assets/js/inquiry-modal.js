(function () {
    if (window.__inquiryModalBound) return;
    window.__inquiryModalBound = true;

    function openDeliveredModal(customMessage) {
        const modalEl = document.getElementById("inquiryDeliveredModal");
        if (!modalEl) return;

        const textEl = document.getElementById("inquiryDeliveredModalText");
        if (textEl && customMessage) {
            textEl.textContent = customMessage;
        }

        if (window.bootstrap && window.bootstrap.Modal) {
            const instance =
                window.bootstrap.Modal.getOrCreateInstance(modalEl);
            instance.show();
        } else {
            modalEl.classList.add("show");
            modalEl.style.display = "block";
        }
    }

    document.addEventListener("DOMContentLoaded", function () {
        const modalEl = document.getElementById("inquiryDeliveredModal");
        const flashMsg = modalEl
            ? modalEl.getAttribute("data-flash-message")
            : "";
        if (flashMsg) {
            openDeliveredModal(flashMsg);
        }
    });

    document.addEventListener("submit", function (e) {
        const form = e.target.closest("#frontendInquiryForm");
        if (!form) return;

        e.preventDefault();

        const submitBtn = form.querySelector("#inquirySubmitBtn");
        const formData = new FormData(form);

        if (submitBtn) submitBtn.disabled = true;

        fetch(form.action, {
            method: "POST",
            headers: {
                "X-Requested-With": "XMLHttpRequest",
                Accept: "application/json",
                "X-CSRF-TOKEN":
                    form.querySelector('input[name="_token"]')?.value || "",
            },
            body: formData,
        })
            .then(async function (response) {
                const data = await response.json().catch(function () {
                    return {};
                });
                if (response.ok) {
                    form.reset();
                    openDeliveredModal(
                        data.message || "Your message has been delivered.",
                    );
                } else {
                    const firstError = data.errors
                        ? Object.values(data.errors).flat()[0]
                        : data.message || "Please check your form fields.";
                    alert(firstError);
                }
            })
            .catch(function () {
                form.submit();
            })
            .finally(function () {
                if (submitBtn) submitBtn.disabled = false;
            });
    });
})();
