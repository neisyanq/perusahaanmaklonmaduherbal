/**
 * CV. Rizki Barokah — Corporate Interactive Controller
 * Modular vanilla JS: scroll progress, active nav, reveal transitions,
 * KPI counters, editorial tabs, filterable catalog, process stepper,
 * MOQ package estimator, interactive Indonesia map, FAQ, modals & PHP AJAX form.
 */
(function () {
    'use strict';

    const qs = (sel, root = document) => root.querySelector(sel);
    const qsa = (sel, root = document) => Array.from(root.querySelectorAll(sel));

    /* ------------------------------------------------------------------
       1. Sticky Header, Scroll Progress Bar, Active Nav & Back-to-Top
       ------------------------------------------------------------------ */
    const header = qs('#siteHeader');
    const progressEl = qs('#scrollProgress');
    const backToTop = qs('#backToTop');
    const navLinks = qsa('.main-nav a.nav-link[href^="#"]');
    const sections = navLinks
        .map((link) => {
            const href = link.getAttribute('href');
            return href && href.length > 1 ? qs(href) : null;
        })
        .filter(Boolean);

    function handleScroll() {
        const scrollY = window.scrollY;
        const maxScroll = document.documentElement.scrollHeight - window.innerHeight;
        const pct = maxScroll > 0 ? Math.min(100, (scrollY / maxScroll) * 100) : 0;

        if (progressEl) progressEl.style.width = `${pct}%`;
        if (header) header.classList.toggle('is-scrolled', scrollY > 18);
        if (backToTop) backToTop.classList.toggle('is-visible', scrollY > 420);

        let currentId = sections[0]?.id || '';
        for (const sec of sections) {
            if (scrollY >= sec.offsetTop - 160) {
                currentId = sec.id;
            }
        }
        navLinks.forEach((link) => {
            link.classList.toggle('is-active', link.getAttribute('href') === `#${currentId}`);
        });
    }

    window.addEventListener('scroll', handleScroll, { passive: true });
    handleScroll();

    if (backToTop) {
        backToTop.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    /* ------------------------------------------------------------------
       2. Mobile Navigation Drawer
       ------------------------------------------------------------------ */
    const navToggle = qs('#navToggle');
    const mobileDrawer = qs('#mobileDrawer');

    function setDrawerState(open) {
        if (!mobileDrawer || !navToggle) return;
        mobileDrawer.classList.toggle('is-open', open);
        mobileDrawer.setAttribute('aria-hidden', String(!open));
        navToggle.setAttribute('aria-expanded', String(open));
        document.body.style.overflow = open ? 'hidden' : '';
    }

    if (navToggle) {
        navToggle.addEventListener('click', () => setDrawerState(true));
    }
    qsa('[data-close-drawer]').forEach((el) => {
        el.addEventListener('click', () => setDrawerState(false));
    });

    /* ------------------------------------------------------------------
       3. Scroll Reveal Observer & Animated KPI Counters
       ------------------------------------------------------------------ */
    const revealEls = qsa('.reveal');
    if ('IntersectionObserver' in window) {
        const revealObs = new IntersectionObserver(
            (entries, observer) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
        );
        revealEls.forEach((el) => revealObs.observe(el));
    } else {
        revealEls.forEach((el) => el.classList.add('is-visible'));
    }

    const counters = qsa('[data-counter]');
    function animateCounter(el) {
        const target = parseInt(el.dataset.counter, 10) || 0;
        const duration = 900;
        const startTime = performance.now();

        function tick(now) {
            const elapsed = now - startTime;
            const progress = Math.min(elapsed / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            el.textContent = String(Math.round(eased * target));
            if (progress < 1) requestAnimationFrame(tick);
        }
        requestAnimationFrame(tick);
    }

    if (counters.length && 'IntersectionObserver' in window) {
        const counterObs = new IntersectionObserver(
            (entries, observer) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        animateCounter(entry.target);
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.4 }
        );
        counters.forEach((c) => counterObs.observe(c));
    }

    /* ------------------------------------------------------------------
       4. Corporate Editorial Tabs with Sliding Ink Bar
       ------------------------------------------------------------------ */
    const tabBar = qs('.editorial-tabs');
    const tabBtns = qsa('.editorial-tab');
    const tabPanels = qsa('.tab-panel');
    const tabInkBar = qs('.tab-ink-bar');

    function updateTabInk(activeBtn) {
        if (!activeBtn || !tabInkBar || !tabBar) return;
        const left = activeBtn.offsetLeft;
        const width = activeBtn.offsetWidth;
        tabInkBar.style.width = `${width}px`;
        tabInkBar.style.transform = `translateX(${left}px)`;
    }

    tabBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetKey = btn.dataset.tabTarget;
            tabBtns.forEach((b) => {
                const active = b === btn;
                b.classList.toggle('is-active', active);
                b.setAttribute('aria-selected', String(active));
            });
            tabPanels.forEach((panel) => {
                const match = panel.id === `tab-panel-${targetKey}`;
                panel.classList.toggle('is-active', match);
                panel.hidden = !match;
            });
            updateTabInk(btn);
        });
    });

    const initTab = qs('.editorial-tab.is-active');
    if (initTab) {
        window.addEventListener('load', () => updateTabInk(initTab));
        window.addEventListener('resize', () => updateTabInk(qs('.editorial-tab.is-active')));
        updateTabInk(initTab);
    }

    /* ------------------------------------------------------------------
       5. Filterable Product Catalog + Footer Category Jump
       ------------------------------------------------------------------ */
    const filterBtns = qsa('.filter-btn');
    const productCards = qsa('.product-card');
    const catalogCount = qs('#catalogCount');

    function applyCategoryFilter(slug) {
        let visibleCount = 0;
        filterBtns.forEach((b) => b.classList.toggle('is-active', b.dataset.filter === slug));

        productCards.forEach((card) => {
            const match = slug === 'all' || card.dataset.category === slug;
            card.classList.toggle('is-hidden', !match);
            if (match) {
                visibleCount++;
                card.style.animation = 'none';
                void card.offsetHeight;
                card.style.animation = 'fadeSlideIn 0.36s cubic-bezier(0.16, 1, 0.3, 1)';
            }
        });

        if (catalogCount) {
            catalogCount.textContent = `${visibleCount} Lini Produk`;
        }
    }

    filterBtns.forEach((btn) => {
        btn.addEventListener('click', () => applyCategoryFilter(btn.dataset.filter));
    });

    qsa('[data-jump-category]').forEach((link) => {
        link.addEventListener('click', () => {
            applyCategoryFilter(link.dataset.jumpCategory);
        });
    });

    /* ------------------------------------------------------------------
       6. Interactive 5-Step Process Stepper
       ------------------------------------------------------------------ */
    const stepTriggers = qsa('.step-trigger');
    const stepPanels = qsa('.step-detail');
    let activeStep = 0;

    function goToStep(index) {
        const total = stepTriggers.length;
        if (!total) return;
        activeStep = (index + total) % total;

        stepTriggers.forEach((btn, idx) => {
            const isAct = idx === activeStep;
            btn.classList.toggle('is-active', isAct);
            btn.setAttribute('aria-selected', String(isAct));
        });

        stepPanels.forEach((panel, idx) => {
            const isAct = idx === activeStep;
            panel.classList.toggle('is-active', isAct);
            panel.hidden = !isAct;
        });
    }

    stepTriggers.forEach((btn) => {
        btn.addEventListener('click', () => goToStep(parseInt(btn.dataset.stepIndex, 10)));
    });

    qsa('[data-step-dir]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const delta = btn.dataset.stepDir === 'next' ? 1 : -1;
            goToStep(activeStep + delta);
        });
    });

    /* ------------------------------------------------------------------
       9. Corporate FAQ Accordion
       ------------------------------------------------------------------ */
    const faqItems = qsa('.faq-item');
    faqItems.forEach((item) => {
        const trigger = qs('.faq-trigger', item);
        if (!trigger) return;
        trigger.addEventListener('click', () => {
            const wasOpen = item.classList.contains('is-open');
            faqItems.forEach((other) => {
                other.classList.remove('is-open');
                qs('.faq-trigger', other)?.setAttribute('aria-expanded', 'false');
            });
            if (!wasOpen) {
                item.classList.add('is-open');
                trigger.setAttribute('aria-expanded', 'true');
            }
        });
    });

    /* ------------------------------------------------------------------
       10. Product Detail Modal & Article Reader Modal
       ------------------------------------------------------------------ */
    const productModal = qs('#productModal');
    const articleModal = qs('#articleModal');
    let activeProductObj = null;

    function openModal(modalEl) {
        if (!modalEl) return;
        modalEl.classList.add('is-open');
        modalEl.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function closeAllModals() {
        [productModal, articleModal].forEach((m) => {
            if (!m) return;
            m.classList.remove('is-open');
            m.setAttribute('aria-hidden', 'true');
        });
        document.body.style.overflow = '';
    }

    qsa('[data-close-modal]').forEach((btn) => {
        btn.addEventListener('click', closeAllModals);
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeAllModals();
            setDrawerState(false);
        }
    });

    qsa('.js-open-product').forEach((btn) => {
        btn.addEventListener('click', () => {
            const card = btn.closest('.product-card');
            if (!card) return;
            try {
                const prod = JSON.parse(card.dataset.product || '{}');
                activeProductObj = prod;
                const modalImg = qs('#modalProductImg');
                const modalPlaceholder = qs('#modalProductPlaceholder');
                if (prod.image) {
                    modalImg.src = prod.image;
                    modalImg.alt = prod.title || '';
                    modalImg.hidden = false;
                    if (modalPlaceholder) modalPlaceholder.hidden = true;
                } else {
                    modalImg.removeAttribute('src');
                    modalImg.alt = '';
                    modalImg.hidden = true;
                    if (modalPlaceholder) modalPlaceholder.hidden = false;
                }
                qs('#modalProductSku').textContent = prod.code || '';
                qs('#modalProductCat').textContent = prod.category_label || '';
                qs('#productModalTitle').textContent = prod.title || '';
                qs('#modalProductDesc').textContent = prod.description || '';
                qs('#modalProductMoq').textContent = prod.moq || '';
                qs('#modalProductLead').textContent = prod.lead_time || '';
                qs('#modalProductPack').textContent = prod.packaging || '';
                qs('#modalProductLegal').textContent = prod.legal_status || '';

                const vWrap = qs('#modalProductVariants');
                vWrap.innerHTML = '';
                (prod.variants || []).forEach((v) => {
                    const span = document.createElement('span');
                    span.textContent = v;
                    vWrap.appendChild(span);
                });

                const hWrap = qs('#modalProductHighlights');
                hWrap.innerHTML = '';
                (prod.highlights || []).forEach((h) => {
                    const li = document.createElement('li');
                    li.textContent = h;
                    hWrap.appendChild(li);
                });

                openModal(productModal);
            } catch (err) {
                console.error(err);
            }
        });
    });

    const modalRequestBtn = qs('#modalRequestBtn');
    if (modalRequestBtn) {
        modalRequestBtn.addEventListener('click', () => {
            closeAllModals();
            qs('#konsultasi')?.scrollIntoView({ behavior: 'smooth' });
            setTimeout(() => qs('#fNama')?.focus(), 450);
        });
    }

    qsa('.js-open-article').forEach((btn) => {
        btn.addEventListener('click', () => {
            const card = btn.closest('.article-card');
            if (!card) return;
            try {
                const art = JSON.parse(card.dataset.article || '{}');
                qs('#modalArticleCat').textContent = art.category || '';
                qs('#modalArticleDate').textContent = `${art.date || ''} · ${art.read || ''}`;
                qs('#articleModalTitle').textContent = art.title || '';

                const bodyWrap = qs('#modalArticleBody');
                bodyWrap.innerHTML = '';
                (art.body || []).forEach((para) => {
                    const p = document.createElement('p');
                    p.textContent = para;
                    bodyWrap.appendChild(p);
                });
                openModal(articleModal);
            } catch (err) {
                console.error(err);
            }
        });
    });

    /* ------------------------------------------------------------------
       11. Corporate Consultation Form (AJAX POST to api/konsultasi.php)
       ------------------------------------------------------------------ */
    const form = qs('#consultationForm');
    const feedback = qs('#formFeedback');
    const submitBtn = qs('#submitBtn');

    function clearErrors() {
        qsa('.field-error').forEach((el) => (el.textContent = ''));
        if (feedback) {
            feedback.hidden = true;
            feedback.className = 'form-feedback';
            feedback.innerHTML = '';
        }
    }

    if (form) {
        // Pastikan semua kolom form kosong saat halaman dimuat & sinkronkan tampilan placeholder <select>
        const selectEls = qsa('select', form);
        function syncSelectPlaceholders() {
            selectEls.forEach((sel) => {
                sel.classList.toggle('is-placeholder', !sel.value);
            });
        }
        selectEls.forEach((sel) => sel.addEventListener('change', syncSelectPlaceholders));
        form.addEventListener('reset', () => setTimeout(syncSelectPlaceholders, 0));
        form.reset();
        syncSelectPlaceholders();

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            clearErrors();

            const formData = new FormData(form);
            const payload = Object.fromEntries(formData.entries());

            // Client-side quick validation
            let hasClientErr = false;
            if (!payload.nama || payload.nama.trim().length < 2) {
                qs('[data-error-for="nama"]').textContent = 'Mohon masukkan nama lengkap Anda.';
                hasClientErr = true;
            }
            if (payload.email && payload.email.trim() !== '') {
                const emailOk = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(payload.email.trim());
                if (!emailOk) {
                    qs('[data-error-for="email"]').textContent = 'Format alamat email belum valid.';
                    hasClientErr = true;
                }
            }
            if (!payload.whatsapp || payload.whatsapp.replace(/\D/g, '').length < 9) {
                qs('[data-error-for="whatsapp"]').textContent = 'Mohon masukkan nomor WhatsApp aktif yang valid.';
                hasClientErr = true;
            }
            if (!payload.kategori) {
                qs('[data-error-for="kategori"]').textContent = 'Pilih kategori produk yang diminati.';
                hasClientErr = true;
            }
            if (hasClientErr) return;

            const btnLabel = qs('.btn-label', submitBtn);
            submitBtn.disabled = true;
            if (btnLabel) btnLabel.textContent = 'Memproses Permintaan...';

            try {
                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload),
                });
                const data = await res.json();

                if (!res.ok) {
                    if (data.errors) {
                        Object.entries(data.errors).forEach(([field, msg]) => {
                            const errEl = qs(`[data-error-for="${field}"]`);
                            if (errEl) errEl.textContent = msg;
                        });
                    }
                    feedback.className = 'form-feedback is-error';
                    feedback.textContent = data.message || 'Terjadi kendala validasi. Silakan periksa kembali data Anda.';
                    feedback.hidden = false;
                } else {
                    feedback.className = 'form-feedback is-success';
                    feedback.innerHTML = `<strong>${data.message}</strong>`;
                    if (data.whatsapp_url) {
                        const a = document.createElement('a');
                        a.href = data.whatsapp_url;
                        a.target = '_blank';
                        a.rel = 'noopener noreferrer';
                        a.className = 'wa-continue-link';
                        a.textContent = 'Lanjutkan Percakapan via WhatsApp Resmi →';
                        feedback.appendChild(document.createElement('br'));
                        feedback.appendChild(a);
                    }
                    feedback.hidden = false;
                    form.reset();
                }
            } catch (err) {
                feedback.className = 'form-feedback is-error';
                feedback.textContent = 'Pastikan website dijalankan melalui server PHP lokal (seperti Laragon atau XAMPP) agar formulir dapat menyimpan data.';
                feedback.hidden = false;
            } finally {
                submitBtn.disabled = false;
                if (btnLabel) btnLabel.textContent = 'Kirim Permintaan Konsultasi';
            }
        });
    }

    /* ------------------------------------------------------------------
       12. Interactive Facility Production Image Slider (#profil)
       ------------------------------------------------------------------ */
    const facilitySlider = qs('#facilitySlider');
    if (facilitySlider) {
        const track = qs('#facilitySliderTrack', facilitySlider);
        const slides = qsa('.slider-slide', facilitySlider);
        const dots = qsa('.slider-dot', facilitySlider);
        const prevBtn = qs('#facilityPrevBtn', facilitySlider);
        const nextBtn = qs('#facilityNextBtn', facilitySlider);
        const counterEl = qs('#facilitySliderCounter', facilitySlider);
        const tagEl = qs('#facilitySlideTag', facilitySlider);
        const titleEl = qs('#facilitySlideTitle', facilitySlider);
        const captionEl = qs('#facilitySlideCaption', facilitySlider);

        let currentSlide = 0;
        let autoTimer = null;
        let touchStartX = 0;

        function renderSlide(idx) {
            const total = slides.length;
            if (!total) return;
            currentSlide = (idx + total) % total;

            if (track) {
                track.style.transform = `translateX(-${currentSlide * 100}%)`;
            }

            slides.forEach((s, i) => s.classList.toggle('is-active', i === currentSlide));
            dots.forEach((d, i) => {
                const active = i === currentSlide;
                d.classList.toggle('is-active', active);
                d.setAttribute('aria-selected', String(active));
            });

            const activeSlide = slides[currentSlide];
            if (counterEl) {
                counterEl.textContent = `0${currentSlide + 1} / 0${total}`;
            }
            if (activeSlide) {
                if (tagEl) tagEl.textContent = activeSlide.dataset.slideTag || '';
                if (titleEl) titleEl.textContent = activeSlide.dataset.slideTitle || '';
                if (captionEl) captionEl.textContent = activeSlide.dataset.slideCaption || '';
            }
        }

        function startAutoPlay() {
            stopAutoPlay();
            if (slides.length > 1) {
                autoTimer = setInterval(() => renderSlide(currentSlide + 1), 4500);
            }
        }

        function stopAutoPlay() {
            if (autoTimer) {
                clearInterval(autoTimer);
                autoTimer = null;
            }
        }

        if (prevBtn) prevBtn.addEventListener('click', () => { renderSlide(currentSlide - 1); startAutoPlay(); });
        if (nextBtn) nextBtn.addEventListener('click', () => { renderSlide(currentSlide + 1); startAutoPlay(); });

        dots.forEach((dot) => {
            dot.addEventListener('click', () => {
                renderSlide(parseInt(dot.dataset.slideTo, 10));
                startAutoPlay();
            });
        });

        facilitySlider.addEventListener('mouseenter', stopAutoPlay);
        facilitySlider.addEventListener('mouseleave', startAutoPlay);

        // Mobile swipe support
        facilitySlider.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0].clientX;
            stopAutoPlay();
        }, { passive: true });

        facilitySlider.addEventListener('touchend', (e) => {
            const dx = e.changedTouches[0].clientX - touchStartX;
            if (Math.abs(dx) > 40) {
                renderSlide(dx < 0 ? currentSlide + 1 : currentSlide - 1);
            }
            startAutoPlay();
        }, { passive: true });

        renderSlide(0);
        startAutoPlay();
    }


    /* ------------------------------------------------------------------
       13. Video Maklon Player Controller (Single Active Playback)
       ------------------------------------------------------------------ */
    const maklonVideos = qsa('.maklon-video');
    if (maklonVideos.length) {
        maklonVideos.forEach((video) => {
            video.addEventListener('play', () => {
                maklonVideos.forEach((other) => {
                    if (other !== video && !other.paused) {
                        other.pause();
                    }
                });
            });
        });
    }


    /* ------------------------------------------------------------------
       14. Partnership Mega-Menu Dropdown (Desktop) & Mobile Accordion
       ------------------------------------------------------------------ */
    const partnershipItem = qs('#partnershipDropdown');
    const partnershipTrigger = qs('#partnershipTrigger');
    const partnershipMenu = qs('#partnershipMegaMenu');
    let megaCloseTimer = null;

    function setPartnershipOpen(open) {
        if (!partnershipTrigger || !partnershipMenu) return;
        partnershipTrigger.classList.toggle('is-open', open);
        partnershipTrigger.setAttribute('aria-expanded', String(open));
        partnershipMenu.classList.toggle('is-open', open);
        partnershipMenu.setAttribute('aria-hidden', String(!open));
    }

    if (partnershipItem && partnershipTrigger && partnershipMenu) {
        const cancelClose = () => {
            if (megaCloseTimer) {
                clearTimeout(megaCloseTimer);
                megaCloseTimer = null;
            }
        };

        const scheduleClose = () => {
            cancelClose();
            megaCloseTimer = setTimeout(() => setPartnershipOpen(false), 180);
        };

        // Desktop hover open/close with smooth grace period
        partnershipItem.addEventListener('mouseenter', () => {
            cancelClose();
            setPartnershipOpen(true);
        });
        partnershipItem.addEventListener('mouseleave', scheduleClose);

        partnershipMenu.addEventListener('mouseenter', cancelClose);
        partnershipMenu.addEventListener('mouseleave', scheduleClose);

        // Click toggle (supports touch laptops & keyboard users)
        partnershipTrigger.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            const isOpen = partnershipMenu.classList.contains('is-open');
            setPartnershipOpen(!isOpen);
        });

        // Close when clicking outside header/menu
        document.addEventListener('click', (e) => {
            if (
                partnershipMenu.classList.contains('is-open') &&
                !partnershipItem.contains(e.target) &&
                !partnershipMenu.contains(e.target)
            ) {
                setPartnershipOpen(false);
            }
        });

        // Close on Escape
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                setPartnershipOpen(false);
            }
        });

        // Prevent empty '#' placeholder links from jumping scroll to top
        qsa('.partnership-card, .mobile-partnership-item').forEach((cardLink) => {
            cardLink.addEventListener('click', (e) => {
                if (cardLink.getAttribute('href') === '#') {
                    e.preventDefault();
                }
            });
        });
    }

    // Mobile drawer Partnership accordion
    const mobilePAcc = qs('#mobilePartnershipAcc');
    const mobilePBtn = qs('#mobilePartnershipBtn');
    if (mobilePAcc && mobilePBtn) {
        mobilePBtn.addEventListener('click', () => {
            const willOpen = !mobilePAcc.classList.contains('is-open');
            mobilePAcc.classList.toggle('is-open', willOpen);
            mobilePBtn.setAttribute('aria-expanded', String(willOpen));
        });
    }

})();
