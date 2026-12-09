import './bootstrap';

/**
 * INA BUKET: interaksi halaman.
 * Semua perilaku ditulis tanpa inline script agar mudah dirawat.
 */

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

const on = (element, event, handler, options) => {
    if (element) {
        element.addEventListener(event, handler, options);
    }
};

/* -------------------------------------------------------------------------
 * Header: tinggi, efek scroll, dan indikator navigasi aktif
 * ---------------------------------------------------------------------- */

const header = document.querySelector('[data-header]');
const navLinks = Array.from(document.querySelectorAll('[data-nav-link]'));
const mobileLinks = Array.from(document.querySelectorAll('[data-mobile-link]'));
const sections = Array.from(document.querySelectorAll('main section[id]'));

const syncHeaderHeight = () => {
    const inner = header?.querySelector('.site-header__inner');

    if (inner) {
        document.documentElement.style.setProperty('--header-height', `${Math.round(inner.getBoundingClientRect().height)}px`);
    }
};

const setActiveLink = (id) => {
    [...navLinks, ...mobileLinks].forEach((link) => {
        const target = link.getAttribute('href')?.replace('#', '');
        link.classList.toggle('is-active', target === id);

        if (target === id) {
            link.setAttribute('aria-current', 'true');
        } else {
            link.removeAttribute('aria-current');
        }
    });
};

const updateScrollState = () => {
    if (header) {
        header.classList.toggle('is-scrolled', window.scrollY > 12);
    }

    const backToTop = document.querySelector('[data-back-to-top]');
    if (backToTop) {
        backToTop.classList.toggle('is-visible', window.scrollY > 520);
    }
};

let activeSectionId = 'beranda';

if (sections.length) {
    const sectionObserver = new IntersectionObserver(
        (entries) => {
            const visible = entries
                .filter((entry) => entry.isIntersecting)
                .sort((a, b) => b.intersectionRatio - a.intersectionRatio);

            if (visible.length) {
                activeSectionId = visible[0].target.id;
                setActiveLink(activeSectionId);
            }
        },
        {
            rootMargin: '-42% 0px -48% 0px',
            threshold: [0, 0.05, 0.25, 0.5, 0.75],
        },
    );

    sections.forEach((section) => sectionObserver.observe(section));
}

syncHeaderHeight();
updateScrollState();

on(window, 'scroll', updateScrollState, { passive: true });
on(window, 'resize', syncHeaderHeight);

/* -------------------------------------------------------------------------
 * Mobile navigation
 * ---------------------------------------------------------------------- */

const navToggle = document.querySelector('[data-nav-toggle]');
const mobileNav = document.querySelector('[data-mobile-nav]');

const isMobileNavOpen = () => navToggle?.getAttribute('aria-expanded') === 'true';

const setMobileNav = (open) => {
    if (!navToggle || !mobileNav) {
        return;
    }

    navToggle.setAttribute('aria-expanded', String(open));
    navToggle.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
    mobileNav.classList.toggle('is-open', open);
    mobileNav.setAttribute('aria-hidden', String(!open));

    if (open) {
        mobileNav.removeAttribute('inert');
        document.body.classList.add('is-locked');
    } else {
        mobileNav.setAttribute('inert', '');
        document.body.classList.remove('is-locked');
    }
};

on(navToggle, 'click', () => setMobileNav(!isMobileNavOpen()));

mobileLinks.forEach((link) => {
    on(link, 'click', () => setMobileNav(false));
});

on(document, 'keydown', (event) => {
    if (event.key === 'Escape' && isMobileNavOpen()) {
        setMobileNav(false);
        navToggle?.focus();
    }
});

on(window, 'resize', () => {
    if (window.innerWidth >= 960 && isMobileNavOpen()) {
        setMobileNav(false);
    }
});

/* -------------------------------------------------------------------------
 * Smooth scroll dengan kompensasi header
 * ---------------------------------------------------------------------- */

const scrollToTarget = (target, behavior = prefersReducedMotion.matches ? 'auto' : 'smooth') => {
    const headerOffset = header ? header.getBoundingClientRect().height + 16 : 16;
    const element = typeof target === 'string' ? document.querySelector(target) : target;

    if (!element) {
        return;
    }

    const top = element.getBoundingClientRect().top + window.scrollY - headerOffset;
    window.scrollTo({ top: Math.max(top, 0), behavior });
};

on(document, 'click', (event) => {
    const link = event.target.closest('a[href^="#"]');

    if (!link) {
        return;
    }

    const hash = link.getAttribute('href');

    if (!hash || hash === '#') {
        return;
    }

    const target = document.querySelector(hash);

    if (!target) {
        return;
    }

    event.preventDefault();

    if (isMobileNavOpen()) {
        setMobileNav(false);
    }

    scrollToTarget(target);

    if (history.pushState) {
        history.pushState(null, '', hash);
    } else {
        window.location.hash = hash;
    }
});

on(document.querySelector('[data-back-to-top]'), 'click', () => {
    window.scrollTo({ top: 0, behavior: prefersReducedMotion.matches ? 'auto' : 'smooth' });
});

/* -------------------------------------------------------------------------
 * Scroll reveal
 * ---------------------------------------------------------------------- */

const revealItems = Array.from(document.querySelectorAll('[data-reveal]'));

if (revealItems.length) {
    if (prefersReducedMotion.matches) {
        revealItems.forEach((item) => item.classList.add('is-visible'));
    } else {
        const revealObserver = new IntersectionObserver(
            (entries, observer) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            {
                rootMargin: '0px 0px -8% 0px',
                threshold: 0.12,
            },
        );

        revealItems.forEach((item) => revealObserver.observe(item));
    }
}

/* -------------------------------------------------------------------------
 * Filter produk
 * ---------------------------------------------------------------------- */

const filterButtons = Array.from(document.querySelectorAll('[data-filter]'));
const productCards = Array.from(document.querySelectorAll('[data-product-card]'));
const filterStatus = document.querySelector('[data-filter-status]');

filterButtons.forEach((button) => {
    on(button, 'click', () => {
        const filter = button.dataset.filter;

        filterButtons.forEach((item) => {
            const isActive = item === button;
            item.classList.toggle('is-active', isActive);
            item.setAttribute('aria-pressed', String(isActive));
        });

        let visible = 0;

        productCards.forEach((card) => {
            const matches = filter === 'all' || card.dataset.category === filter;
            card.classList.toggle('is-hidden', !matches);

            if (matches) {
                visible += 1;
            }
        });

        if (filterStatus) {
            filterStatus.textContent = `Menampilkan ${visible} buket`;
        }
    });
});

/* -------------------------------------------------------------------------
 * Dialog helper (native <dialog>)
 * ---------------------------------------------------------------------- */

const openDialog = (dialog) => {
    if (!dialog) {
        return;
    }

    if (typeof dialog.showModal === 'function') {
        dialog.showModal();
    } else {
        dialog.setAttribute('open', '');
    }

    document.body.classList.add('is-locked');
};

const closeDialog = (dialog) => {
    if (!dialog) {
        return;
    }

    if (typeof dialog.close === 'function') {
        dialog.close();
    } else {
        dialog.removeAttribute('open');
    }

    if (!document.querySelector('dialog[open]')) {
        document.body.classList.remove('is-locked');
    }
};

document.querySelectorAll('dialog').forEach((dialog) => {
    on(dialog, 'click', (event) => {
        if (event.target === dialog) {
            closeDialog(dialog);
        }
    });

    on(dialog, 'close', () => {
        if (!document.querySelector('dialog[open]')) {
            document.body.classList.remove('is-locked');
        }
    });
});

/* -------------------------------------------------------------------------
 * Modal detail produk
 * ---------------------------------------------------------------------- */

const productDialog = document.querySelector('[data-product-dialog]');

if (productDialog) {
    const fields = {
        name: productDialog.querySelector('[data-product-name]'),
        category: productDialog.querySelector('[data-product-category]'),
        description: productDialog.querySelector('[data-product-description]'),
        price: productDialog.querySelector('[data-product-price]'),
        image: productDialog.querySelector('[data-product-image]'),
        order: productDialog.querySelector('[data-product-order]'),
    };

    document.querySelectorAll('[data-product-modal-open]').forEach((trigger) => {
        on(trigger, 'click', () => {
            const data = trigger.dataset;

            if (fields.name) fields.name.textContent = data.name ?? '';
            if (fields.category) fields.category.textContent = data.category ?? '';
            if (fields.description) fields.description.textContent = data.description ?? '';
            if (fields.price) fields.price.textContent = data.price ?? '';
            if (fields.image) {
                fields.image.src = data.image ?? '';
                fields.image.alt = data.alt ?? '';
            }
            if (fields.order) fields.order.href = data.order ?? '#';

            openDialog(productDialog);
        });
    });

    on(productDialog.querySelector('[data-product-close]'), 'click', () => closeDialog(productDialog));
}

/* -------------------------------------------------------------------------
 * Lightbox galeri
 * ---------------------------------------------------------------------- */

const lightbox = document.querySelector('[data-lightbox]');
const galleryItems = Array.from(document.querySelectorAll('[data-gallery-item]'));

if (lightbox && galleryItems.length) {
    const image = lightbox.querySelector('[data-lightbox-image]');
    const caption = lightbox.querySelector('[data-lightbox-caption]');
    const counter = lightbox.querySelector('[data-lightbox-counter]');
    let currentIndex = 0;

    const renderLightbox = (index) => {
        currentIndex = (index + galleryItems.length) % galleryItems.length;
        const item = galleryItems[currentIndex];

        if (image) {
            image.src = item.dataset.full ?? '';
            image.alt = item.dataset.alt ?? '';
        }

        if (caption) {
            caption.textContent = item.dataset.caption ?? '';
        }

        if (counter) {
            const pad = (value) => String(value).padStart(2, '0');
            counter.textContent = `${pad(currentIndex + 1)} / ${pad(galleryItems.length)}`;
        }
    };

    galleryItems.forEach((item, index) => {
        on(item, 'click', () => {
            renderLightbox(index);
            openDialog(lightbox);
        });
    });

    on(lightbox.querySelector('[data-lightbox-prev]'), 'click', () => renderLightbox(currentIndex - 1));
    on(lightbox.querySelector('[data-lightbox-next]'), 'click', () => renderLightbox(currentIndex + 1));
    on(lightbox.querySelector('[data-lightbox-close]'), 'click', () => closeDialog(lightbox));

    on(document, 'keydown', (event) => {
        if (!lightbox.hasAttribute('open')) {
            return;
        }

        if (event.key === 'ArrowLeft') {
            renderLightbox(currentIndex - 1);
        } else if (event.key === 'ArrowRight') {
            renderLightbox(currentIndex + 1);
        }
    });

    let touchStartX = null;

    on(lightbox, 'touchstart', (event) => {
        touchStartX = event.changedTouches[0]?.clientX ?? null;
    }, { passive: true });

    on(lightbox, 'touchend', (event) => {
        if (touchStartX === null) {
            return;
        }

        const delta = (event.changedTouches[0]?.clientX ?? touchStartX) - touchStartX;

        if (Math.abs(delta) > 45) {
            renderLightbox(delta > 0 ? currentIndex - 1 : currentIndex + 1);
        }

        touchStartX = null;
    }, { passive: true });
}

/* -------------------------------------------------------------------------
 * Form pemesanan: ringkasan langsung, alamat, dan status kirim
 * ---------------------------------------------------------------------- */

const orderForm = document.querySelector('[data-order-form]');

if (orderForm) {
    const summary = {
        image: orderForm.querySelector('[data-summary-image]'),
        name: orderForm.querySelector('[data-summary-name]'),
        price: orderForm.querySelector('[data-summary-price]'),
        quantity: orderForm.querySelector('[data-summary-quantity]'),
        date: orderForm.querySelector('[data-summary-date]'),
        budget: orderForm.querySelector('[data-summary-budget]'),
        delivery: orderForm.querySelector('[data-summary-delivery]'),
    };

    const spotlight = {
        image: orderForm.querySelector('[data-spotlight-image]'),
        name: orderForm.querySelector('[data-spotlight-name]'),
        description: orderForm.querySelector('[data-spotlight-description]'),
    };

    const productInputs = Array.from(orderForm.querySelectorAll('input[name="product"]'));
    const bouquetCards = Array.from(orderForm.querySelectorAll('[data-bouquet-card]'));
    const quantityInput = orderForm.querySelector('input[name="quantity"]');
    const qtyDecBtn = orderForm.querySelector('[data-qty-dec]');
    const qtyIncBtn = orderForm.querySelector('[data-qty-inc]');
    const dateInput = orderForm.querySelector('input[name="event_date"]');
    const budgetInput = orderForm.querySelector('[data-budget-input]');
    const budgetChips = Array.from(orderForm.querySelectorAll('[data-budget-chip]'));
    const deliveryInputs = Array.from(orderForm.querySelectorAll('input[name="delivery_method"]'));
    const modeCards = Array.from(orderForm.querySelectorAll('[data-mode-card]'));
    const addressField = orderForm.querySelector('[data-address-field]');
    const addressInput = addressField?.querySelector('textarea');
    const notesInput = orderForm.querySelector('#design_notes');
    const notesCounter = orderForm.querySelector('[data-notes-counter]');
    const noteChips = Array.from(orderForm.querySelectorAll('[data-note-chip]'));

    const formatDate = (value) => {
        if (!value) {
            return 'Belum dipilih';
        }

        const date = new Date(`${value}T00:00:00`);

        if (Number.isNaN(date.getTime())) {
            return 'Belum dipilih';
        }

        return new Intl.DateTimeFormat('id-ID', {
            day: 'numeric',
            month: 'long',
            year: 'numeric',
        }).format(date);
    };

    const syncProduct = () => {
        const selected = productInputs.find((input) => input.checked);

        bouquetCards.forEach((card) => {
            const radio = card.querySelector('input[name="product"]');
            card.classList.toggle('is-selected', Boolean(radio?.checked));
        });

        if (!selected) {
            return;
        }

        if (summary.name) summary.name.textContent = selected.dataset.name ?? '';
        if (summary.price) summary.price.textContent = selected.dataset.price ?? '';

        if (summary.image) {
            summary.image.src = selected.dataset.image ?? '';
            summary.image.alt = selected.dataset.name ?? '';
        }

        if (spotlight.name) spotlight.name.textContent = selected.dataset.name ?? '';
        if (spotlight.description) {
            spotlight.description.textContent = selected.dataset.description ?? '';
        }
        if (spotlight.image) {
            spotlight.image.src = selected.dataset.image ?? '';
            spotlight.image.alt = selected.dataset.name ?? '';
        }
    };

    const clampQuantity = (raw) => {
        const min = Number.parseInt(quantityInput?.min ?? '1', 10) || 1;
        const max = Number.parseInt(quantityInput?.max ?? '50', 10) || 50;
        const parsed = Number.parseInt(String(raw), 10);

        if (!Number.isFinite(parsed)) {
            return min;
        }

        return Math.min(max, Math.max(min, parsed));
    };

    const syncQuantity = () => {
        const min = Number.parseInt(quantityInput?.min ?? '1', 10) || 1;
        const max = Number.parseInt(quantityInput?.max ?? '50', 10) || 50;
        const safe = clampQuantity(quantityInput?.value ?? min);

        if (summary.quantity) {
            summary.quantity.textContent = `${safe} buket`;
        }

        if (qtyDecBtn) {
            qtyDecBtn.disabled = safe <= min;
        }

        if (qtyIncBtn) {
            qtyIncBtn.disabled = safe >= max;
        }
    };

    const syncDate = () => {
        if (summary.date) {
            summary.date.textContent = formatDate(dateInput?.value ?? '');
        }
    };

    const syncBudget = (value) => {
        const nextValue = value ?? budgetInput?.value ?? 'Belum ditentukan';

        if (budgetInput) {
            budgetInput.value = nextValue;
        }

        budgetChips.forEach((chip) => {
            const isActive = chip.dataset.budgetChip === nextValue;
            chip.classList.toggle('is-active', isActive);
            chip.setAttribute('aria-pressed', String(isActive));
        });

        if (summary.budget) {
            summary.budget.textContent = nextValue || 'Belum ditentukan';
        }
    };

    const syncDelivery = () => {
        const selected = deliveryInputs.find((input) => input.checked);
        const isDelivery = selected?.value === 'delivery';

        modeCards.forEach((card) => {
            const radio = card.querySelector('input[name="delivery_method"]');
            card.classList.toggle('is-selected', Boolean(radio?.checked));
        });

        if (summary.delivery) {
            summary.delivery.textContent = selected?.dataset.deliveryLabel ?? 'Ambil sendiri';
        }

        if (addressField) {
            addressField.hidden = !isDelivery;
        }

        if (addressInput) {
            addressInput.disabled = !isDelivery;
            addressInput.required = isDelivery;
        }
    };

    const syncNotes = () => {
        if (!notesInput) {
            return;
        }

        const value = notesInput.value;
        const length = value.length;
        const max = Number.parseInt(notesInput.getAttribute('maxlength') ?? '2000', 10) || 2000;

        if (notesCounter) {
            notesCounter.textContent = `${length} / ${max}`;
            notesCounter.classList.toggle('is-ready', length >= 10);
        }

        const normalized = value.toLowerCase();
        noteChips.forEach((chip) => {
            const snippet = (chip.dataset.noteChip ?? '').toLowerCase();
            chip.classList.toggle('is-used', Boolean(snippet && normalized.includes(snippet)));
        });
    };

    productInputs.forEach((input) => on(input, 'change', syncProduct));
    on(quantityInput, 'input', syncQuantity);
    on(quantityInput, 'change', () => {
        if (quantityInput) {
            quantityInput.value = String(clampQuantity(quantityInput.value));
        }
        syncQuantity();
    });

    on(qtyDecBtn, 'click', () => {
        if (!quantityInput) return;
        quantityInput.value = String(clampQuantity((Number.parseInt(quantityInput.value, 10) || 1) - 1));
        syncQuantity();
    });

    on(qtyIncBtn, 'click', () => {
        if (!quantityInput) return;
        quantityInput.value = String(clampQuantity((Number.parseInt(quantityInput.value, 10) || 1) + 1));
        syncQuantity();
    });

    on(dateInput, 'change', syncDate);

    budgetChips.forEach((chip) => {
        on(chip, 'click', () => {
            syncBudget(chip.dataset.budgetChip ?? 'Belum ditentukan');
        });
    });

    deliveryInputs.forEach((input) => on(input, 'change', syncDelivery));

    on(notesInput, 'input', syncNotes);

    noteChips.forEach((chip) => {
        on(chip, 'click', () => {
            if (!notesInput) return;
            const snippet = chip.dataset.noteChip ?? '';
            if (!snippet) return;

            const current = notesInput.value.trim();
            if (current.toLowerCase().includes(snippet.toLowerCase())) {
                notesInput.focus();
                return;
            }

            const separator = current === '' ? '' : current.endsWith(',') || current.endsWith('.') ? ' ' : ', ';
            notesInput.value = `${current}${separator}${snippet}`;
            syncNotes();
            notesInput.focus();
        });
    });

    const isStaticOrder = orderForm.hasAttribute('data-static-order');

    if (isStaticOrder) {
        const requestedProduct = new URLSearchParams(window.location.search).get('produk');
        const matchingProduct = requestedProduct
            ? productInputs.find((input) => input.value === requestedProduct)
            : null;

        if (matchingProduct) {
            matchingProduct.checked = true;
        }

        if (dateInput) {
            const now = new Date();
            const yyyy = now.getFullYear();
            const mm = String(now.getMonth() + 1).padStart(2, '0');
            const dd = String(now.getDate()).padStart(2, '0');
            dateInput.min = `${yyyy}-${mm}-${dd}`;
        }
    }

    syncProduct();
    syncQuantity();
    syncDate();
    syncBudget();
    syncDelivery();
    syncNotes();

    const generateStaticCode = () => {
        const now = new Date();
        const yy = String(now.getFullYear()).slice(-2);
        const mm = String(now.getMonth() + 1).padStart(2, '0');
        const dd = String(now.getDate()).padStart(2, '0');
        const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        let rand = '';
        for (let i = 0; i < 4; i += 1) {
            rand += chars[Math.floor(Math.random() * chars.length)];
        }
        return `IB-${yy}${mm}${dd}-${rand}`;
    };

    on(orderForm, 'submit', (event) => {
        if (isStaticOrder) {
            event.preventDefault();

            const honeypot = orderForm.querySelector('input[name="company_website"]');
            if (honeypot && honeypot.value.trim() !== '') {
                return;
            }

            if (!orderForm.reportValidity()) {
                return;
            }

            const selectedProduct = productInputs.find((input) => input.checked);
            const productName = selectedProduct?.dataset.name ?? 'Buket Pilihan';
            const customerName = (orderForm.querySelector('#customer_name')?.value ?? '').trim();
            const qtyValue = Number.parseInt(quantityInput?.value ?? '1', 10);
            const quantity = Number.isFinite(qtyValue) && qtyValue > 0 ? qtyValue : 1;
            const rawDate = dateInput?.value ?? '';
            const formattedDate = rawDate ? formatDate(rawDate) : '';
            const budget = orderForm.querySelector('#budget')?.value || 'Belum ditentukan';
            const selectedDelivery = deliveryInputs.find((input) => input.checked);
            const isDelivery = selectedDelivery?.value === 'delivery';
            const deliveryLabel = selectedDelivery?.dataset.deliveryLabel ?? 'Ambil sendiri';
            const address = isDelivery ? (addressInput?.value ?? '').trim() : '';
            const notes = (orderForm.querySelector('#design_notes')?.value ?? '').trim();
            const code = generateStaticCode();

            const lines = [
                'Halo Ina Buket, saya sudah mengisi form pemesanan.',
                '',
                `Kode pesanan: ${code}`,
                `Nama: ${customerName}`,
                `Produk: ${productName} (${quantity} buket)`,
            ];

            if (formattedDate && formattedDate !== 'Belum dipilih') {
                lines.push(`Tanggal acara: ${formattedDate}`);
            }

            lines.push(`Anggaran: ${budget}`);
            lines.push(`Pengambilan: ${deliveryLabel}`);

            if (address) {
                lines.push(`Alamat: ${address}`);
            }

            lines.push(`Detail desain: ${notes}`);
            lines.push('');
            lines.push('Mohon konfirmasi ketersediaan, harga final, dan jadwal pengerjaannya. Terima kasih.');

            const waNumber = (orderForm.dataset.whatsappNumber ?? '').replace(/\D+/g, '');
            const waUrl = `https://wa.me/${waNumber}?text=${encodeURIComponent(lines.join('\n'))}`;

            const successBox = document.querySelector('[data-static-success]');
            const headBox = document.querySelector('[data-order-head]');

            if (successBox) {
                const setText = (sel, val) => {
                    const el = successBox.querySelector(sel);
                    if (el) el.textContent = val;
                };

                setText('[data-static-name]', customerName);
                setText('[data-static-code]', code);
                setText('[data-static-code-card]', code);
                setText('[data-static-product]', `${productName} ${quantity} buket`);
                setText('[data-static-date]', formattedDate || 'Belum ditentukan');
                setText('[data-static-budget]', budget);
                setText('[data-static-delivery]', deliveryLabel);
                setText('[data-static-notes]', notes);

                const addrWrap = successBox.querySelector('[data-static-address-wrap]');
                if (addrWrap) {
                    addrWrap.hidden = !address;
                    setText('[data-static-address]', address);
                }

                const waBtn = successBox.querySelector('[data-static-whatsapp]');
                if (waBtn) {
                    waBtn.href = waUrl;
                }

                if (headBox) headBox.hidden = true;
                orderForm.hidden = true;
                successBox.hidden = false;
                window.scrollTo({ top: 0, behavior: prefersReducedMotion.matches ? 'auto' : 'smooth' });
            } else {
                window.open(waUrl, '_blank', 'noopener');
            }

            return;
        }

        const submit = orderForm.querySelector('[data-order-submit]');
        const label = submit?.querySelector('[data-submit-label]');

        if (!submit) {
            return;
        }

        submit.disabled = true;

        if (label) {
            label.textContent = 'Menyimpan pesanan...';
        }
    });

    const resetStaticBtn = document.querySelector('[data-static-reset]');
    on(resetStaticBtn, 'click', () => {
        const successBox = document.querySelector('[data-static-success]');
        const headBox = document.querySelector('[data-order-head]');

        orderForm.reset();
        syncProduct();
        syncQuantity();
        syncDate();
        syncBudget(budgetChips[0]?.dataset.budgetChip ?? 'Belum ditentukan');
        syncDelivery();
        syncNotes();

        if (successBox) successBox.hidden = true;
        if (headBox) headBox.hidden = false;
        orderForm.hidden = false;
        window.scrollTo({ top: 0, behavior: prefersReducedMotion.matches ? 'auto' : 'smooth' });
    });

    on(window, 'pageshow', () => {
        const submit = orderForm.querySelector('[data-order-submit]');
        const label = submit?.querySelector('[data-submit-label]');

        if (submit) {
            submit.disabled = false;
        }

        if (label) {
            label.textContent = 'Simpan & Lanjut ke WhatsApp';
        }
    });
}

/* -------------------------------------------------------------------------
 * Konfirmasi tindakan destruktif di panel admin
 * ---------------------------------------------------------------------- */

document.querySelectorAll('form[data-confirm]').forEach((form) => {
    on(form, 'submit', (event) => {
        const message = form.dataset.confirm;

        if (message && !window.confirm(message)) {
            event.preventDefault();
        }
    });
});


/* -------------------------------------------------------------------------
 * Back Office: sidebar mobile drawer & live color picker sync
 * ---------------------------------------------------------------------- */

const boSidebar = document.querySelector('[data-bo-sidebar]');
const boBackdrop = document.querySelector('[data-bo-backdrop]');
const boOpenBtn = document.querySelector('[data-bo-open]');
const boCloseBtn = document.querySelector('[data-bo-close]');

const setBoSidebar = (open) => {
    if (!boSidebar) return;
    boSidebar.classList.toggle('is-open', open);
    if (boBackdrop) {
        boBackdrop.hidden = !open;
    }
    document.body.classList.toggle('is-locked', open);
};

on(boOpenBtn, 'click', () => setBoSidebar(true));
on(boCloseBtn, 'click', () => setBoSidebar(false));
on(boBackdrop, 'click', () => setBoSidebar(false));

document.querySelectorAll('[data-color-picker]').forEach((picker) => {
    const key = picker.dataset.colorPicker;
    const textInput = document.querySelector(`[data-color-text="${key}"]`);

    on(picker, 'input', () => {
        if (textInput) {
            textInput.value = picker.value;
        }
    });

    on(textInput, 'input', () => {
        if (/^#[0-9a-fA-F]{6}$/.test(textInput.value)) {
            picker.value = textInput.value;
        }
    });
});
