// =============================================
// VELVO — MAIN JAVASCRIPT
// =============================================

document.addEventListener('DOMContentLoaded', function () {

    // ---- NAVBAR SCROLL SHADOW ----
    const navbar = document.getElementById('mainNavbar');
    if (navbar) {
        window.addEventListener('scroll', function () {
            navbar.classList.toggle('scrolled', window.scrollY > 10);
        });
    }

    // ---- PROFILE DROPDOWN ----
    const profileToggle = document.getElementById('profileToggle');
    const profileDropdown = document.getElementById('profileDropdown');
    if (profileToggle && profileDropdown) {
        profileToggle.addEventListener('click', function (e) {
            e.stopPropagation();
            profileDropdown.classList.toggle('open');
        });
        document.addEventListener('click', function () {
            profileDropdown.classList.remove('open');
        });
        profileDropdown.addEventListener('click', function (e) {
            e.stopPropagation();
        });
    }

    // ---- MOBILE HAMBURGER / CATEGORY NAV ----
    const hamburger    = document.getElementById('hamburger');
    const categoryNav  = document.getElementById('categoryNav');
    const mobileOverlay = document.getElementById('mobileOverlay');

    if (hamburger && categoryNav) {
        hamburger.addEventListener('click', function () {
            hamburger.classList.toggle('open');
            categoryNav.classList.toggle('open');
            if (mobileOverlay) {
                mobileOverlay.style.display = categoryNav.classList.contains('open') ? 'block' : 'none';
            }
        });
        if (mobileOverlay) {
            mobileOverlay.addEventListener('click', function () {
                hamburger.classList.remove('open');
                categoryNav.classList.remove('open');
                mobileOverlay.style.display = 'none';
            });
        }
    }

    // ---- AUTO HERO SLIDER ----
    const slider = document.querySelector('.hero-slider');
    if (slider) {
        const slides    = slider.querySelectorAll('.slide');
        const dots      = slider.querySelectorAll('.dot');
        const prevBtn   = slider.querySelector('.slider-prev');
        const nextBtn   = slider.querySelector('.slider-next');
        let current     = 0;
        let autoTimer   = null;

        function goTo(index) {
            slides[current].classList.remove('active');
            if (dots[current]) dots[current].classList.remove('active');
            current = (index + slides.length) % slides.length;
            slides[current].classList.add('active');
            if (dots[current]) dots[current].classList.add('active');
        }

        function startAuto() {
            autoTimer = setInterval(function () { goTo(current + 1); }, 4500);
        }

        function stopAuto() { clearInterval(autoTimer); }

        if (slides.length > 1) {
            if (prevBtn) prevBtn.addEventListener('click', function () { stopAuto(); goTo(current - 1); startAuto(); });
            if (nextBtn) nextBtn.addEventListener('click', function () { stopAuto(); goTo(current + 1); startAuto(); });
            dots.forEach(function (dot, i) {
                dot.addEventListener('click', function () { stopAuto(); goTo(i); startAuto(); });
            });
            startAuto();
        }
    }

    // ---- QUANTITY SELECTOR ----
    document.querySelectorAll('.qty-selector').forEach(function (qs) {
        const minusBtn = qs.querySelector('.qty-btn.minus');
        const plusBtn  = qs.querySelector('.qty-btn.plus');
        const input    = qs.querySelector('.qty-input');

        if (minusBtn && plusBtn && input) {
            minusBtn.addEventListener('click', function () {
                const val = parseInt(input.value) || 1;
                if (val > 1) input.value = val - 1;
                input.dispatchEvent(new Event('change'));
            });
            plusBtn.addEventListener('click', function () {
                const max = parseInt(input.getAttribute('max')) || 99;
                const val = parseInt(input.value) || 1;
                if (val < max) input.value = val + 1;
                input.dispatchEvent(new Event('change'));
            });
            input.addEventListener('input', function () {
                let val = parseInt(input.value);
                const max = parseInt(input.getAttribute('max')) || 99;
                if (isNaN(val) || val < 1) input.value = 1;
                if (val > max) input.value = max;
            });
        }
    });

    // ---- CART QUANTITY UPDATE (inline) ----
    document.querySelectorAll('.cart-qty-form').forEach(function (form) {
        const input = form.querySelector('input[name="quantity"]');
        if (input) {
            input.addEventListener('change', function () {
                form.submit();
            });
        }
    });

    // ---- FADE-IN ON SCROLL ----
    const fadeEls = document.querySelectorAll('.fade-in');
    if (fadeEls.length) {
        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });
        fadeEls.forEach(function (el) { observer.observe(el); });
    }

    // ---- CONFIRM DELETE ----
    document.querySelectorAll('[data-confirm]').forEach(function (el) {
        el.addEventListener('click', function (e) {
            const msg = el.getAttribute('data-confirm') || 'Are you sure?';
            if (!confirm(msg)) e.preventDefault();
        });
    });

    // ---- FLASH MESSAGE AUTO DISMISS ----
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            alert.style.transition = 'opacity .5s ease';
            alert.style.opacity = '0';
            setTimeout(function () { alert.remove(); }, 500);
        }, 4000);
    });

    // ---- PRODUCT GALLERY THUMB CLICK ----
    const mainImg = document.getElementById('mainProductImage');
    if (mainImg) {
        document.querySelectorAll('.thumb').forEach(function (thumb) {
            thumb.addEventListener('click', function () {
                document.querySelectorAll('.thumb').forEach(function (t) { t.classList.remove('active'); });
                thumb.classList.add('active');
                const imgSrc = thumb.getAttribute('data-src');
                mainImg.style.opacity = '0';
                setTimeout(function () {
                    mainImg.src = imgSrc;
                    mainImg.style.opacity = '1';
                }, 150);
                mainImg.style.transition = 'opacity .2s ease';
            });
        });
    }

    // ---- ADMIN SIDEBAR TOGGLE (Mobile) ----
    const sidebarToggle = document.getElementById('sidebarToggle');
    const adminSidebar  = document.querySelector('.admin-sidebar');
    if (sidebarToggle && adminSidebar) {
        sidebarToggle.addEventListener('click', function () {
            adminSidebar.classList.toggle('open');
        });
        // Close on outside click
        document.addEventListener('click', function (e) {
            if (!adminSidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
                adminSidebar.classList.remove('open');
            }
        });
    }

    // ---- PAYMENT METHOD TOGGLE ----
    document.querySelectorAll('.payment-option input[type="radio"]').forEach(function (radio) {
        radio.addEventListener('change', function () {
            document.querySelectorAll('.payment-option').forEach(function (opt) {
                opt.style.borderColor = '';
                opt.style.background  = '';
            });
            if (radio.checked) {
                radio.closest('.payment-option').style.borderColor = 'var(--primary)';
                radio.closest('.payment-option').style.background  = 'var(--primary-light)';
            }
        });
    });
    // Initialize first selected
    const checkedPayment = document.querySelector('.payment-option input[type="radio"]:checked');
    if (checkedPayment) {
        checkedPayment.closest('.payment-option').style.borderColor = 'var(--primary)';
        checkedPayment.closest('.payment-option').style.background  = 'var(--primary-light)';
    }

    // ---- FORM VALIDATION ----
    document.querySelectorAll('form[data-validate]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            let valid = true;
            form.querySelectorAll('[required]').forEach(function (field) {
                field.classList.remove('is-invalid');
                if (!field.value.trim()) {
                    field.classList.add('is-invalid');
                    valid = false;
                }
            });
            if (!valid) {
                e.preventDefault();
                const firstInvalid = form.querySelector('.is-invalid');
                if (firstInvalid) firstInvalid.focus();
            }
        });
    });

    // ---- SMOOTH SCROLL ----
    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
        anchor.addEventListener('click', function (e) {
            const target = document.querySelector(anchor.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    // ---- WISHLIST HEART TOGGLE (visual) ----
    document.querySelectorAll('.wishlist-btn').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            // Allow default form behavior, just animate
            btn.classList.toggle('wishlisted');
            btn.style.transform = 'scale(1.3)';
            setTimeout(function () { btn.style.transform = ''; }, 200);
        });
    });

    // ---- ADMIN TABLE SEARCH FILTER ----
    const tableSearchInput = document.getElementById('tableSearch');
    if (tableSearchInput) {
        tableSearchInput.addEventListener('input', function () {
            const query = tableSearchInput.value.toLowerCase();
            document.querySelectorAll('.admin-table tbody tr').forEach(function (row) {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(query) ? '' : 'none';
            });
        });
    }

    // ---- STATS COUNTER ANIMATION ----
    document.querySelectorAll('.stat-value[data-count]').forEach(function (el) {
        const target = parseInt(el.getAttribute('data-count'));
        const prefix = el.getAttribute('data-prefix') || '';
        const suffix = el.getAttribute('data-suffix') || '';
        let current = 0;
        const step  = Math.ceil(target / 50);
        const timer = setInterval(function () {
            current = Math.min(current + step, target);
            el.textContent = prefix + current.toLocaleString('en-IN') + suffix;
            if (current >= target) clearInterval(timer);
        }, 25);
    });

});
