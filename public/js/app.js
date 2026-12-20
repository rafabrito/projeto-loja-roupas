// import './bootstrap';

// código do header e da navbar
document.addEventListener('DOMContentLoaded', function () {
    const headerActions = document.getElementById('headerActions');
    const searchForm = document.getElementById('headerSearchForm');
    const searchInput = document.getElementById('headerSearchInput');
    const searchToggle = document.getElementById('headerSearchToggle');
    const searchClose = document.getElementById('headerSearchClose');

    if (!headerActions || !searchForm || !searchInput || !searchToggle || !searchClose) {
        return;
    }

    const setSearchOpen = function (open) {
        searchForm.classList.toggle('is-open', open);
        headerActions.classList.toggle('is-search-open', open);
        searchToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    };

    searchToggle.addEventListener('click', function () {
        const isOpen = searchForm.classList.contains('is-open');

        if (!isOpen) {
            setSearchOpen(true);
            searchInput.focus();
            return;
        }

        if (searchInput.value.trim() !== '') {
            searchForm.submit();
            return;
        }

        searchInput.focus();
    });

    searchClose.addEventListener('click', function () {
        setSearchOpen(false);
        searchToggle.focus();
    });

    searchInput.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            setSearchOpen(false);
            searchToggle.focus();
        }
    });

    // Comportamento da navbar ao rolar e botão flutuante desktop (>= 992px)
    const siteHeader = document.getElementById('siteHeader');
    const backToTopBtn = document.getElementById('backToNavbarBtn');
    const DESKTOP_BREAKPOINT = 992;
    let downWheelCount = 0;
    let lastWheelAt = 0;
    let lastScrollY = window.scrollY;

    const isDesktop = function () {
        return window.innerWidth >= DESKTOP_BREAKPOINT;
    };

    const setNavHidden = function (hidden) {
        if (!siteHeader) {
            return;
        }
        siteHeader.classList.toggle('is-nav-hidden', hidden);
    };

    const updateBackToTopVisibility = function () {
        if (!siteHeader || !backToTopBtn) {
            return;
        }

        if (!isDesktop()) {
            backToTopBtn.classList.remove('is-visible');
            return;
        }

        const rect = siteHeader.getBoundingClientRect();
        const navbarVisible = rect.bottom > 2;
        backToTopBtn.classList.toggle('is-visible', !navbarVisible);
    };

    window.addEventListener('wheel', function (event) {
        if (!isDesktop() || !siteHeader) {
            return;
        }

        const now = Date.now();
        if (now - lastWheelAt < 110 || Math.abs(event.deltaY) < 8) {
            return;
        }
        lastWheelAt = now;

        const headerHeight = siteHeader.offsetHeight || 100;

        if (event.deltaY > 0) {
            downWheelCount += 1;
            if (downWheelCount >= 2) {
                setNavHidden(true);
            }
        } else if (event.deltaY < 0) {
            downWheelCount = 0;
            // 1 rolagem para cima próximo da navbar exibe e mantém fixa
            if (window.scrollY <= headerHeight * 4) {
                setNavHidden(false);
            }
        }

        updateBackToTopVisibility();
    }, { passive: true });

    window.addEventListener('scroll', function () {
        const currentScrollY = window.scrollY;

        if (!isDesktop()) {
            setNavHidden(false);
            lastScrollY = currentScrollY;
            updateBackToTopVisibility();
            return;
        }

        const headerHeight = (siteHeader && siteHeader.offsetHeight) ? siteHeader.offsetHeight : 100;
        const scrolledByScrollbar = (Date.now() - lastWheelAt) > 150;

        if (currentScrollY <= 10) {
            downWheelCount = 0;
            setNavHidden(false);
        } else if (scrolledByScrollbar) {
            if (currentScrollY > lastScrollY && currentScrollY > headerHeight * 1.5) {
                setNavHidden(true);
            } else if (currentScrollY < lastScrollY && currentScrollY <= headerHeight * 4) {
                downWheelCount = 0;
                setNavHidden(false);
            }
        }

        lastScrollY = currentScrollY;
        updateBackToTopVisibility();
    }, { passive: true });

    window.addEventListener('resize', function () {
        if (!isDesktop()) {
            downWheelCount = 0;
            setNavHidden(false);
        }
        updateBackToTopVisibility();
    });

    if (backToTopBtn) {
        backToTopBtn.addEventListener('click', function () {
            downWheelCount = 0;
            setNavHidden(false);
            backToTopBtn.classList.remove('is-visible');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    updateBackToTopVisibility();
});