document.addEventListener("DOMContentLoaded", function () {
    const contentArea =
        document.querySelector("#admin-main-content") ||
        document.querySelector("main") ||
        document.body;

    // 1. GENERIC AJAX LINK INTERCEPTION (SPA Navigation)
    document.addEventListener("click", function (e) {
        const link = e.target.closest("a");

        if (
            link &&
            link.href &&
            link.hostname === window.location.hostname &&
            !link.hasAttribute("data-bs-toggle") &&
            !link.classList.contains("no-ajax")
        ) {
            if (
                link.getAttribute("href").includes("#") ||
                link.getAttribute("target") === "_blank"
            ) {
                return;
            }

            e.preventDefault();
            const url = link.href;

            fetch(url, {
                headers: {
                    "X-Requested-With": "XMLHttpRequest",
                },
            })
                .then((response) => {
                    if (!response.ok) {
                        throw new Error("HTTP Status " + response.status);
                    }
                    return response.text();
                })
                .then((html) => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, "text/html");

                    // Fresh CSRF token sync karein
                    const newCsrf = doc
                        .querySelector('meta[name="csrf-token"]')
                        ?.getAttribute("content");
                    const currentCsrf = document.querySelector(
                        'meta[name="csrf-token"]',
                    );
                    if (newCsrf && currentCsrf) {
                        currentCsrf.setAttribute("content", newCsrf);
                    }

                    const newContent =
                        doc.querySelector("#admin-main-content") ||
                        doc.querySelector("main") ||
                        doc.body;

                    if (newContent) {
                        contentArea.innerHTML = newContent.innerHTML;
                        window.history.pushState({ path: url }, "", url);
                    }
                })
                .catch((error) =>
                    console.error("AJAX Navigation Error:", error),
                );
        }
    });

    // Browser ke Back/Forward buttons handle karna
    window.addEventListener("popstate", function () {
        fetch(window.location.href, {
            headers: { "X-Requested-With": "XMLHttpRequest" },
        })
            .then((response) => response.text())
            .then((html) => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, "text/html");
                const newContent =
                    doc.querySelector("#admin-main-content") ||
                    doc.querySelector("main") ||
                    doc.body;
                if (newContent) {
                    contentArea.innerHTML = newContent.innerHTML;
                }
            });
    });

    // 2. GENERIC AJAX FORM SUBMISSION (Supports CREATE, UPDATE & DELETE)
    document.addEventListener("submit", function (e) {
        const form = e.target;

        if (
            form &&
            form.tagName === "FORM" &&
            !form.classList.contains("no-ajax")
        ) {
            if (form.method.toUpperCase() === "GET") return;

            e.preventDefault();

            const url = form.action;
            const methodInput = form.querySelector(
                'input[name="_method"]',
            )?.value;
            const method = methodInput
                ? methodInput.toUpperCase()
                : form.method.toUpperCase();

            const submitBtn = form.querySelector('[type="submit"]');
            const originalBtnText = submitBtn ? submitBtn.innerHTML : "";
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML =
                    '<i class="fas fa-spinner fa-spin me-1"></i> Processing...';
            }

            const csrfToken =
                document
                    .querySelector('meta[name="csrf-token"]')
                    ?.getAttribute("content") || "";

            const formData = new FormData(form);
            if (!formData.has("_token") && csrfToken) {
                formData.append("_token", csrfToken);
            }
            if (method === "DELETE" && !formData.has("_method")) {
                formData.append("_method", "DELETE");
            }

            fetch(url, {
                method: "POST", // Laravel _method spoofing ke sath hamesha POST safe rehta hai
                headers: {
                    "X-Requested-With": "XMLHttpRequest",
                    "X-CSRF-TOKEN": csrfToken,
                    Accept: "application/json, text/html, */*",
                },
                body: formData,
            })
                .then(async (response) => {
                    if (response.redirected) {
                        window.location.href = response.url;
                        return null;
                    }

                    const contentType =
                        response.headers.get("content-type") || "";
                    const payload = contentType.includes("application/json")
                        ? await response.json()
                        : await response.text();

                    if (!response.ok) {
                        throw {
                            status: response.status,
                            payload: payload,
                        };
                    }

                    return payload;
                })
                .then((data) => {
                    if (data === null) return;

                    if (typeof data === "object" && data !== null) {
                        if (data.status === false) {
                            throw {
                                status: 422,
                                payload: data,
                            };
                        }
                        alert(data.message || "Action completed successfully!");
                    }

                    // Delete modal open ho to clean tareeqay se band karein
                    const modalEl = form.closest(".modal");
                    if (modalEl && window.bootstrap) {
                        const modalInstance =
                            bootstrap.Modal.getInstance(modalEl);
                        if (modalInstance) modalInstance.hide();
                    }

                    location.reload();
                })
                .catch((error) => {
                    console.error("Form Submission Error:", error);

                    const errorMsg =
                        error?.payload?.message ||
                        (error?.status === 419
                            ? "Session expire ho gaya hai (419). Page refresh karein."
                            : "Kuch ghalat ho gaya! Barah-e-karam dobara koshish karein.");

                    alert(errorMsg);

                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalBtnText;
                    }
                });
        }
    });
});
