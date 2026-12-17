(function () {
    "use strict";

    const CONTAINER_SELECTOR = "#ajax-page-content";
    const INQUIRY_FORM_SELECTOR = "#frontendInquiryForm";

    // Force instant scroll to top (Bootstrap 5 ke smooth scroll ko bypass karke)
    function forceScrollTop() {
        const htmlEl = document.documentElement;
        const bodyEl = document.body;
        const prevHtmlBehavior = htmlEl.style.scrollBehavior;
        const prevBodyBehavior = bodyEl.style.scrollBehavior;

        htmlEl.style.setProperty("scroll-behavior", "auto", "important");
        bodyEl.style.setProperty("scroll-behavior", "auto", "important");

        window.scrollTo(0, 0);
        htmlEl.scrollTop = 0;
        bodyEl.scrollTop = 0;

        requestAnimationFrame(() => {
            window.scrollTo(0, 0);
            htmlEl.scrollTop = 0;
            bodyEl.scrollTop = 0;
            htmlEl.style.scrollBehavior = prevHtmlBehavior;
            bodyEl.style.scrollBehavior = prevBodyBehavior;
        });
    }

    // Confirmation modal open karne ka helper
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

    // Naye AJAX content par theme plugins & animations re-init karna
    function reinitFrontendPlugins(rootElement) {
        const scope = rootElement || document;

        if (window.jQuery && typeof jQuery.fn.magnificPopup === "function") {
            jQuery(scope)
                .find(".popup-image, .mfp-image")
                .magnificPopup({
                    type: "image",
                    gallery: { enabled: true },
                });
        }

        if (window.jQuery && typeof jQuery.fn.appear === "function") {
            jQuery(scope)
                .find(".odometer")
                .each(function () {
                    const el = jQuery(this);
                    const countTo = el.attr("data-count");
                    if (countTo) {
                        el.appear(function () {
                            el.html(countTo);
                        });
                    }
                });
        }

        if (window.gsap) {
            if (window.SplitText) {
                jQuery(scope)
                    .find(".split-text")
                    .each(function () {
                        if (!this.dataset.splitDone) {
                            try {
                                new SplitText(this, { type: "words,chars" });
                                this.dataset.splitDone = "1";
                            } catch (e) {}
                        }
                    });
            }
            if (window.ScrollTrigger) {
                ScrollTrigger.clearScrollMemory &&
                    ScrollTrigger.clearScrollMemory();
                ScrollTrigger.refresh(true);
            }
        }

        // Agar normal redirect se flash message aaya ho to modal dikhayein
        const modalEl = document.getElementById("inquiryDeliveredModal");
        const flashMsg = modalEl
            ? modalEl.getAttribute("data-flash-message")
            : "";
        if (flashMsg && !modalEl.dataset.flashShown) {
            modalEl.dataset.flashShown = "1";
            openDeliveredModal(flashMsg);
        }
    }

    // URL ko AJAX ke zariye load karna
    async function loadUrlViaAjax(url, addToHistory = true) {
        const container = document.querySelector(CONTAINER_SELECTOR);
        if (!container) {
            window.location.href = url;
            return;
        }

        try {
            container.style.opacity = "0.55";
            container.style.transition = "opacity 0.15s ease";

            const response = await fetch(url, {
                method: "GET",
                headers: {
                    "X-Requested-With": "XMLHttpRequest",
                    Accept: "text/html,application/xhtml+xml",
                },
            });

            if (!response.ok) {
                throw new Error("HTTP status " + response.status);
            }

            const htmlText = await response.text();
            const parser = new DOMParser();
            const doc = parser.parseFromString(htmlText, "text/html");

            const newContainer = doc.querySelector(CONTAINER_SELECTOR);
            if (!newContainer) {
                window.location.href = url;
                return;
            }

            if (doc.title) {
                document.title = doc.title;
            }

            // Purane ScrollTriggers aur unki scroll memory clear karein
            if (window.ScrollTrigger) {
                if (typeof ScrollTrigger.clearScrollMemory === "function") {
                    ScrollTrigger.clearScrollMemory();
                }
                if (typeof ScrollTrigger.getAll === "function") {
                    ScrollTrigger.getAll().forEach((st) => st.kill());
                }
            }

            // DOM swap se pehle aur foran baad scroll top force karein
            forceScrollTop();

            container.innerHTML = newContainer.innerHTML;
            container.style.opacity = "1";

            if (addToHistory) {
                window.history.pushState(
                    { ajaxUrl: url },
                    doc.title || "",
                    url,
                );
            }

            forceScrollTop();
            reinitFrontendPlugins(container);

            // Plugins re-init hone ke baad ek baar phir top par lock karein
            setTimeout(forceScrollTop, 50);

            document.dispatchEvent(
                new CustomEvent("frontend:ajaxLoaded", {
                    detail: { url, container },
                }),
            );
        } catch (err) {
            container.style.opacity = "1";
            window.location.href = url;
        }
    }

    // Inquiry form ko generic AJAX ke zariye submit karna
    async function handleInquiryFormSubmit(form) {
        if (form.dataset.submitting === "1") return;
        form.dataset.submitting = "1";

        const submitBtn = form.querySelector('button[type="submit"]');
        const formData = new FormData(form);
        const csrfToken =
            form.querySelector('input[name="_token"]')?.value ||
            document
                .querySelector('meta[name="csrf-token"]')
                ?.getAttribute("content") ||
            "";

        if (submitBtn) submitBtn.disabled = true;

        try {
            const response = await fetch(form.action, {
                method: (form.method || "POST").toUpperCase(),
                headers: {
                    "X-Requested-With": "XMLHttpRequest",
                    Accept: "application/json",
                    "X-CSRF-TOKEN": csrfToken,
                },
                body: formData,
            });

            const data = await response.json().catch(() => ({}));

            if (response.ok) {
                form.reset();
                openDeliveredModal(
                    data.message ||
                        "Aapka message deliver ho gya ha! Hamari team jald aap se rabta karegi.",
                );
            } else {
                const firstError = data.errors
                    ? Object.values(data.errors).flat()[0]
                    : data.message || "Please check your form fields.";
                alert(firstError);
            }
        } catch (err) {
            form.dataset.submitting = "0";
            if (submitBtn) submitBtn.disabled = false;
            form.submit();
            return;
        }

        form.dataset.submitting = "0";
        if (submitBtn) submitBtn.disabled = false;
    }

    function shouldHandleLink(anchor, event) {
        if (!anchor) return false;
        if (
            event.defaultPrevented ||
            event.metaKey ||
            event.ctrlKey ||
            event.shiftKey ||
            event.altKey
        )
            return false;
        if (event.button !== 0) return false;

        const href = anchor.getAttribute("href");
        if (
            !href ||
            href.startsWith("#") ||
            href.startsWith("javascript:") ||
            href.startsWith("mailto:") ||
            href.startsWith("tel:")
        ) {
            return false;
        }
        if (
            anchor.hasAttribute("download") ||
            anchor.dataset.noAjax !== undefined ||
            anchor.classList.contains("no-ajax")
        ) {
            return false;
        }
        if (anchor.getAttribute("target") === "_blank") {
            return false;
        }

        let targetUrl;
        try {
            targetUrl = new URL(anchor.href, window.location.origin);
        } catch (e) {
            return false;
        }

        if (targetUrl.origin !== window.location.origin) {
            return false;
        }

        if (
            targetUrl.pathname === window.location.pathname &&
            targetUrl.search === window.location.search &&
            targetUrl.hash
        ) {
            return false;
        }

        return true;
    }

    document.addEventListener("click", function (event) {
        // Property detail thumbnails swap (AJAX navigation ke baad bhi kaam karega)
        const thumb = event.target.closest(".property-thumb-box");
        if (thumb) {
            const newSrc = thumb.getAttribute("data-src");
            const mainImg = document.getElementById("mainPropertyImage");
            const popupLink = document.getElementById("mainImagePopupLink");

            if (mainImg && newSrc) {
                mainImg.src = newSrc;
            }
            if (popupLink && newSrc) {
                popupLink.href = newSrc;
            }

            document.querySelectorAll(".property-thumb-box").forEach((el) => {
                el.classList.remove("border-primary", "border-2");
            });
            thumb.classList.add("border-primary", "border-2");
            return;
        }

        // Generic AJAX link navigation
        const anchor = event.target.closest("a");
        if (!shouldHandleLink(anchor, event)) return;

        event.preventDefault();
        loadUrlViaAjax(anchor.href, true);
    });

    document.addEventListener("submit", function (event) {
        const inquiryForm = event.target.closest(INQUIRY_FORM_SELECTOR);
        if (!inquiryForm) return;

        event.preventDefault();
        handleInquiryFormSubmit(inquiryForm);
    });

    window.addEventListener("popstate", function () {
        loadUrlViaAjax(window.location.href, false);
    });

    if ("scrollRestoration" in window.history) {
        window.history.scrollRestoration = "manual";
    }

    document.addEventListener("DOMContentLoaded", function () {
        reinitFrontendPlugins(
            document.querySelector(CONTAINER_SELECTOR) || document,
        );
    });
})();
