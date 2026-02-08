// app.js - Updated with jQuery
$(document).ready(function () {
    // Password validation with jQuery
    $('input[type="password"]').on("input", function () {
        const value = $(this).val();
        const passwordRules = $(".password-rules li");

        if (passwordRules.length) {
            const checks = [
                value.length >= 8, // Minimum 8 characters
                /[A-Z]/.test(value), // Contains uppercase
                /[a-z]/.test(value), // Contains lowercase
                /\d/.test(value), // Contains number
                /[^A-Za-z0-9]/.test(value), // Contains special character
            ];

            passwordRules.each(function (index) {
                const rule = $(this);
                const icon = rule.find("i");

                if (checks[index]) {
                    rule.addClass("valid");
                    icon.removeClass("bi-dash-circle text-muted").addClass(
                        "bi-check-circle text-success",
                    );
                } else {
                    rule.removeClass("valid");
                    icon.removeClass("bi-check-circle text-success").addClass(
                        "bi-dash-circle text-muted",
                    );
                }
            });
        }
    });

    // Password visibility toggle with jQuery
    $(".password-toggle-btn").on("click", function () {
        const btn = $(this);
        const input = btn
            .closest(".input-group")
            .find('input[type="password"], input[type="text"]');
        const icon = btn.find("i");

        if (input.attr("type") === "password") {
            input.attr("type", "text");
            icon.removeClass("bi-eye").addClass("bi-eye-slash");
        } else {
            input.attr("type", "password");
            icon.removeClass("bi-eye-slash").addClass("bi-eye");
        }
    });

    // Animate on scroll function with jQuery
    function animateOnScroll() {
        const elements = $(".animate-on-scroll");

        if (elements.length) {
            const observer = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            $(entry.target).addClass(
                                "animate__animated animate__fadeInUp",
                            );
                            observer.unobserve(entry.target);
                        }
                    });
                },
                {
                    threshold: 0.1,
                    rootMargin: "0px 0px -50px 0px",
                },
            );

            elements.each(function () {
                observer.observe(this);
            });
        }
    }

    // Call animateOnScroll
    animateOnScroll();

    // Initialize Bootstrap components with jQuery
    $('[data-bs-toggle="tooltip"]').tooltip();
    $('[data-bs-toggle="popover"]').popover();

    // Form validation with jQuery
    $(".needs-validation").on("submit", function (event) {
        if (!this.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }
        $(this).addClass("was-validated");
    });

    // Auto-dismiss alerts with jQuery
    $(".alert-auto-dismiss").each(function () {
        const alert = $(this);
        setTimeout(function () {
            const bsAlert = new bootstrap.Alert(alert[0]);
            bsAlert.close();
        }, 5000);
    });

    // Confirm before delete with jQuery
    $(".confirm-delete").on("click", function (e) {
        if (!confirm("Are you sure you want to delete this item?")) {
            e.preventDefault();
            return false;
        }
    });

    // Active navigation highlighting
    const currentPath = window.location.pathname;
    $(".navbar-nav .nav-link").each(function () {
        const linkPath = $(this).attr("href");
        if (
            linkPath === currentPath ||
            (linkPath !== "/" && currentPath.startsWith(linkPath))
        ) {
            $(this).addClass("active");
            $(this).closest(".nav-item").addClass("active");
        }
    });

    // Table row hover effects
    $(".table-hover tbody tr").hover(
        function () {
            $(this).addClass("table-active");
        },
        function () {
            $(this).removeClass("table-active");
        },
    );

    // Smooth scroll for anchor links
    $('a[href^="#"]').on("click", function (e) {
        if (this.hash !== "") {
            e.preventDefault();
            const hash = this.hash;
            $("html, body").animate(
                {
                    scrollTop: $(hash).offset().top - 70,
                },
                800,
            );
        }
    });

    // Initialize select2 if available
    if ($.fn.select2) {
        $(".select2").select2({
            theme: "bootstrap-5",
            width: "100%",
        });
    }

    // Initialize datepicker if available
    if ($.fn.datepicker) {
        $(".datepicker").datepicker({
            format: "yyyy-mm-dd",
            autoclose: true,
            todayHighlight: true,
        });
    }

    // Toast notification function
    window.showToast = function (message, type = "info", duration = 5000) {
        const toastContainer = $("#toast-container");
        if (!toastContainer.length) {
            $("body").append(
                '<div id="toast-container" class="position-fixed top-0 end-0 p-3" style="z-index: 1050"></div>',
            );
        }

        const toastId = "toast-" + Date.now();
        const toast = $(`
            <div id="${toastId}" class="toast align-items-center text-bg-${type} border-0" role="alert">
                <div class="d-flex">
                    <div class="toast-body">
                        ${message}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        `);

        $("#toast-container").append(toast);

        const bsToast = new bootstrap.Toast(toast[0], {
            autohide: true,
            delay: duration,
        });

        bsToast.show();

        toast.on("hidden.bs.toast", function () {
            $(this).remove();
        });
    };

    // Error handler for AJAX requests
    $(document).ajaxError(function (event, jqxhr, settings, thrownError) {
        if (jqxhr.status === 419) {
            // CSRF token mismatch
            showToast(
                "Your session has expired. Please refresh the page.",
                "danger",
            );
        } else if (jqxhr.status === 403) {
            // Forbidden
            showToast(
                "You don't have permission to perform this action.",
                "danger",
            );
        } else if (jqxhr.status >= 500) {
            // Server error
            showToast(
                "A server error occurred. Please try again later.",
                "danger",
            );
        }
    });

    // CSRF token setup for AJAX
    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });

    // Debounce function for search inputs
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    // Live search functionality
    $(".live-search").on(
        "input",
        debounce(function () {
            const searchTerm = $(this).val().toLowerCase();
            const container = $(this).data("target")
                ? $($(this).data("target"))
                : $(this).closest(".search-container");

            if (searchTerm.length >= 2) {
                container.find(".search-item").each(function () {
                    const itemText = $(this).text().toLowerCase();
                    $(this).toggle(itemText.includes(searchTerm));
                });
            } else {
                container.find(".search-item").show();
            }
        }, 300),
    );
});
