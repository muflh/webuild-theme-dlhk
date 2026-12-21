import Lenis from 'lenis';

// Interaksi ringan tema DLHK tanpa framework.

// Tombol buka/tutup: <button data-toggle="id-target">
document.addEventListener('click', (event) => {
    const trigger = event.target.closest('[data-toggle]');
    if (!trigger) return;

    const target = document.getElementById(trigger.dataset.toggle);
    if (!target) return;

    const isHidden = target.classList.toggle('hidden');
    trigger.setAttribute('aria-expanded', String(!isHidden));
});

// Dropdown menu berbasis <details data-dropdown>: tutup saat klik di luar.
document.addEventListener('click', (event) => {
    document.querySelectorAll('details[data-dropdown][open]').forEach((dropdown) => {
        if (!dropdown.contains(event.target)) dropdown.removeAttribute('open');
    });
});

// Menu ponsel: tombol [data-menu-toggle="id-menu"] mengontrol panel menu.
const mobileMenuToggles = [...document.querySelectorAll('[data-menu-toggle]')];

const setMobileMenu = (toggle, open) => {
    const target = document.getElementById(toggle.dataset.menuToggle);
    if (!target) return;

    target.classList.toggle('hidden', !open);
    toggle.setAttribute('aria-expanded', String(open));

    const labelOpen = toggle.dataset.labelOpen;
    const labelClose = toggle.dataset.labelClose;
    if (labelOpen && labelClose) {
        toggle.setAttribute('aria-label', open ? labelClose : labelOpen);
    }

    toggle.querySelectorAll('[data-menu-icon]').forEach((icon) => {
        const isCloseIcon = icon.dataset.menuIcon === 'close';
        icon.classList.toggle('hidden', open ? !isCloseIcon : isCloseIcon);
    });
};

const closeMobileMenus = () => {
    mobileMenuToggles.forEach((toggle) => {
        if (toggle.getAttribute('aria-expanded') === 'true') setMobileMenu(toggle, false);
    });
};

mobileMenuToggles.forEach((toggle) => {
    if (!document.getElementById(toggle.dataset.menuToggle)) return;

    toggle.addEventListener('click', () => {
        setMobileMenu(toggle, toggle.getAttribute('aria-expanded') !== 'true');
    });
});

document.addEventListener('click', (event) => {
    mobileMenuToggles.forEach((toggle) => {
        if (toggle.getAttribute('aria-expanded') !== 'true') return;

        const target = document.getElementById(toggle.dataset.menuToggle);
        if (toggle.contains(event.target) || target?.contains(event.target)) return;
        setMobileMenu(toggle, false);
    });
});

document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;

    mobileMenuToggles.forEach((toggle) => {
        if (toggle.getAttribute('aria-expanded') !== 'true') return;
        setMobileMenu(toggle, false);
        toggle.focus();
    });

    document.querySelectorAll('details[data-dropdown][open]').forEach((dropdown) => {
        const summary = dropdown.querySelector(':scope > summary');
        dropdown.removeAttribute('open');
        summary?.focus();
    });
});

if (typeof window !== 'undefined' && typeof window.matchMedia === 'function') {
    const desktopQuery = window.matchMedia('(min-width: 1024px)');
    const closeOnDesktop = (event) => {
        if (event.matches) closeMobileMenus();
    };

    if (typeof desktopQuery.addEventListener === 'function') {
        desktopQuery.addEventListener('change', closeOnDesktop);
    } else if (typeof desktopQuery.addListener === 'function') {
        desktopQuery.addListener(closeOnDesktop);
    }
}

// Akordeon: <div data-accordion="single"> hanya membiarkan satu <details> terbuka.
document.querySelectorAll('[data-accordion="single"]').forEach((accordion) => {
    accordion.addEventListener('toggle', (event) => {
        if (!event.target.open) return;
        accordion.querySelectorAll('details[open]').forEach((item) => {
            if (item !== event.target) item.removeAttribute('open');
        });
    }, true);
});

// Slider: <div data-slider data-interval="5000"> berisi [data-slide], [data-slider-prev|next], [data-slider-dot].
document.querySelectorAll('[data-slider]').forEach((slider) => {
    const slides = [...slider.querySelectorAll('[data-slide]')];
    const dots = [...slider.querySelectorAll('[data-slider-dot]')];
    if (slides.length < 2) return;

    let current = 0;
    let timer = null;

    const show = (index) => {
        current = (index + slides.length) % slides.length;
        slides.forEach((slide, i) => {
            slide.classList.toggle('opacity-0', i !== current);
            slide.classList.toggle('pointer-events-none', i !== current);
            slide.setAttribute('aria-hidden', String(i !== current));
        });
        dots.forEach((dot, i) => dot.setAttribute('aria-current', String(i === current)));
    };

    const restart = () => {
        const interval = Number(slider.dataset.interval || 0);
        clearInterval(timer);
        if (interval > 0) timer = setInterval(() => show(current + 1), interval);
    };

    slider.querySelector('[data-slider-prev]')?.addEventListener('click', () => { show(current - 1); restart(); });
    slider.querySelector('[data-slider-next]')?.addEventListener('click', () => { show(current + 1); restart(); });
    dots.forEach((dot, i) => dot.addEventListener('click', () => { show(i); restart(); }));

    show(0);
    restart();
});

// Filter galeri: tombol [data-filter="kategori"] menyaring item [data-filter-item="kategori"].
// Indikator pill bergeser mengikuti tombol aktif; item yang tampil masuk dengan stagger ringan.
const prefersReducedMotion = () => typeof window !== 'undefined'
    && typeof window.matchMedia === 'function'
    && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

document.querySelectorAll('[data-filter-group]').forEach((group) => {
    const buttons = [...group.querySelectorAll('[data-filter]')];
    const items = [...group.querySelectorAll('[data-filter-item]')];
    const indicator = group.querySelector('[data-filter-indicator]');
    if (!buttons.length) return;

    let activeButton = buttons.find((button) => button.getAttribute('aria-pressed') === 'true') ?? buttons[0];

    const placeIndicator = (button, animate) => {
        if (!indicator || !button) return;
        if (!animate) indicator.style.transition = 'none';
        indicator.style.width = `${button.offsetWidth}px`;
        indicator.style.height = `${button.offsetHeight}px`;
        indicator.style.transform = `translate(${button.offsetLeft}px, ${button.offsetTop}px)`;
        if (!animate) {
            void indicator.offsetWidth;
            indicator.style.removeProperty('transition');
        }
        indicator.classList.add('is-visible');
        indicator.closest('.filter-tabs')?.classList.add('is-ready');
    };

    const syncIndicator = () => placeIndicator(activeButton, false);
    syncIndicator();
    window.addEventListener('resize', syncIndicator, { passive: true });
    if (document.fonts?.ready) document.fonts.ready.then(syncIndicator);

    items.forEach((item) => {
        item.addEventListener('animationend', (event) => {
            if (event.animationName === 'filter-item-in') item.classList.remove('filter-item-enter');
        });
    });

    buttons.forEach((button) => button.addEventListener('click', () => {
        const value = button.dataset.filter;
        activeButton = button;
        buttons.forEach((b) => b.setAttribute('aria-pressed', String(b === button)));
        placeIndicator(button, true);

        const shouldAnimate = !prefersReducedMotion();
        let visibleIndex = 0;
        items.forEach((item) => {
            const show = value === 'all' || item.dataset.filterItem === value;
            item.classList.toggle('hidden', !show);
            item.classList.remove('filter-item-enter');
            if (!show) return;
            if (shouldAnimate) {
                item.style.setProperty('--filter-index', String(Math.min(visibleIndex, 4)));
                void item.offsetWidth;
                item.classList.add('filter-item-enter');
            }
            visibleIndex += 1;
        });
    }));
});

// Progress bar tipis di bagian atas saat navigasi internal (tanpa SPA).
const initPageProgress = () => {
    const bar = document.querySelector('[data-page-progress]');
    if (!bar) return;

    const start = () => {
        if (prefersReducedMotion()) return;
        bar.classList.add('is-active');
    };

    const reset = () => {
        bar.classList.remove('is-active');
        bar.style.transition = 'none';
        bar.style.transform = 'scaleX(0)';
        bar.style.opacity = '0';
        void bar.offsetWidth;
        bar.style.removeProperty('transition');
        bar.style.removeProperty('transform');
        bar.style.removeProperty('opacity');
    };

    document.addEventListener('click', (event) => {
        if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;

        const link = event.target.closest('a[href]');
        if (!link || link.hasAttribute('download')) return;
        if (link.target && link.target !== '_self') return;

        const href = link.getAttribute('href');
        if (!href || href.startsWith('#') || /^(mailto|tel|javascript):/i.test(href)) return;

        try {
            const url = new URL(link.href, window.location.href);
            if (url.origin !== window.location.origin) return;
            if (url.pathname === window.location.pathname && url.search === window.location.search) return;
            start();
        } catch {
            // Abaikan URL yang tidak dapat diurai.
        }
    });

    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement) || event.defaultPrevented) return;
        if (form.target && form.target !== '_self') return;

        try {
            const url = new URL(form.getAttribute('action') || window.location.href, window.location.href);
            if (url.origin === window.location.origin) start();
        } catch {
            // Abaikan URL yang tidak dapat diurai.
        }
    });

    window.addEventListener('beforeunload', start);
    window.addEventListener('pageshow', reset);
};

// Tombol buka/tutup semua FAQ: [data-accordion-toggle-all] di dalam section FAQ.
document.querySelectorAll('[data-accordion-toggle-all]').forEach((button) => {
    const section = button.closest('[data-section-type="faq"]');
    if (!section) return;

    const items = [...section.querySelectorAll('details')];
    if (!items.length) return;

    const updateLabel = () => {
        const allOpen = items.every((item) => item.open);
        button.textContent = allOpen ? 'Tutup semua' : 'Buka semua';
        button.setAttribute('aria-expanded', String(allOpen));
    };

    button.addEventListener('click', () => {
        const allOpen = items.every((item) => item.open);
        items.forEach((item) => { item.open = !allOpen; });
        updateLabel();
    });

    items.forEach((item) => item.addEventListener('toggle', updateLabel));
    updateLabel();
});

// Efek 3D tilt kartu: opt-in lewat atribut data-tilt-card.
// Hanya aktif untuk pointer hover presisi dan nonaktif saat prefers-reduced-motion: reduce.
const initTiltCards = () => {
    const cards = document.querySelectorAll('[data-tilt-card]');
    if (!cards.length || typeof window.matchMedia !== 'function') return;

    const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const maxTilt = 4;

    const resetCard = (card) => {
        card.style.removeProperty('--tilt-rx');
        card.style.removeProperty('--tilt-ry');
        card.style.removeProperty('--tilt-glow-x');
        card.style.removeProperty('--tilt-glow-y');
    };

    cards.forEach((card) => {
        if (card.dataset.tiltReady === 'true') return;
        card.dataset.tiltReady = 'true';

        let frame = 0;
        let point = null;

        const update = () => {
            frame = 0;
            if (!point || !finePointer.matches || reducedMotion.matches) return;

            const rect = card.getBoundingClientRect();
            if (!rect.width || !rect.height) return;

            const px = Math.min(1, Math.max(0, (point.x - rect.left) / rect.width));
            const py = Math.min(1, Math.max(0, (point.y - rect.top) / rect.height));
            const rotateX = (0.5 - py) * maxTilt * 2;
            const rotateY = (px - 0.5) * maxTilt * 2;

            card.style.setProperty('--tilt-rx', `${rotateX.toFixed(2)}deg`);
            card.style.setProperty('--tilt-ry', `${rotateY.toFixed(2)}deg`);
            card.style.setProperty('--tilt-glow-x', `${(px * 100).toFixed(1)}%`);
            card.style.setProperty('--tilt-glow-y', `${(py * 100).toFixed(1)}%`);
        };

        const clear = () => {
            point = null;
            if (frame) {
                cancelAnimationFrame(frame);
                frame = 0;
            }
            resetCard(card);
        };

        card.addEventListener('pointermove', (event) => {
            if (event.pointerType === 'touch') return;
            if (!finePointer.matches || reducedMotion.matches) {
                clear();
                return;
            }

            point = { x: event.clientX, y: event.clientY };
            if (!frame) frame = requestAnimationFrame(update);
        }, { passive: true });

        card.addEventListener('pointerleave', clear, { passive: true });
        card.addEventListener('pointercancel', clear, { passive: true });

        const onMotionChange = () => {
            if (!finePointer.matches || reducedMotion.matches) clear();
        };

        if (typeof finePointer.addEventListener === 'function') {
            finePointer.addEventListener('change', onMotionChange);
            reducedMotion.addEventListener('change', onMotionChange);
        } else if (typeof finePointer.addListener === 'function') {
            finePointer.addListener(onMotionChange);
            reducedMotion.addListener(onMotionChange);
        }
    });
};

// Smooth scroll dengan Lenis; area scroll internal (Customizer, dropdown, overflow) dikecualikan.
const lenisPrevent = (node) => {
    if (!(node instanceof Element)) return false;
    if (node.id === 'wb-customizer-host') return true;
    if (node.closest('[data-lenis-prevent], .drawer, .modal, .modal-host, .picker-list, .tabs')) return true;

    const overflowY = window.getComputedStyle(node).overflowY;
    return (overflowY === 'auto' || overflowY === 'scroll') && node.scrollHeight > node.clientHeight + 1;
};

const initSmoothScroll = () => {
    if (typeof window === 'undefined' || typeof Element === 'undefined') return;

    new Lenis({
        autoRaf: true,
        anchors: { offset: -80 },
        prevent: lenisPrevent,
        respectReducedMotion: true,
    });
};

const initThemeMotion = () => {
    initTiltCards();
    initSmoothScroll();
    initPageProgress();
};

if (typeof document !== 'undefined') {
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initThemeMotion, { once: true });
    } else {
        initThemeMotion();
    }
}
