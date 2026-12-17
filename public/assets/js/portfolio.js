(function () {
    'use strict';

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* ======================================================================
       1. Alternância de Tema (Dark / Light)
       ====================================================================== */
    const themeToggle = document.getElementById('themeToggle');
    if (themeToggle) {
        themeToggle.addEventListener('click', () => {
            const current = document.documentElement.getAttribute('data-theme') || 'dark';
            const next = current === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', next);
            try {
                localStorage.setItem('fk_theme', next);
            } catch (e) {}
        });
    }

    /* ======================================================================
       2. Menu Mobile + Navegação Suave por Âncora
       ====================================================================== */
    const mobileBtn = document.getElementById('mobileMenuBtn');
    const mobileDrawer = document.getElementById('mobileDrawer');

    function closeMobileMenu() {
        if (!mobileBtn || !mobileDrawer) return;
        mobileBtn.setAttribute('aria-expanded', 'false');
        mobileDrawer.classList.remove('is-open');
        mobileDrawer.setAttribute('aria-hidden', 'true');
    }

    if (mobileBtn && mobileDrawer) {
        mobileBtn.addEventListener('click', () => {
            const open = mobileDrawer.classList.toggle('is-open');
            mobileBtn.setAttribute('aria-expanded', String(open));
            mobileDrawer.setAttribute('aria-hidden', String(!open));
        });

        mobileDrawer.addEventListener('click', (e) => {
            if (e.target === mobileDrawer || e.target.closest('a')) {
                closeMobileMenu();
            }
        });
    }

    // Navegação suave controlada por clique (evita conflito com scroll listeners)
    document.querySelectorAll('a[href^="#"], a[href*="/#"]').forEach((anchor) => {
        anchor.addEventListener('click', (e) => {
            const href = anchor.getAttribute('href') || '';
            const hashIdx = href.indexOf('#');
            if (hashIdx === -1) return;

            const targetId = href.slice(hashIdx + 1);
            if (!targetId) return;

            const targetEl = document.getElementById(targetId);
            if (!targetEl) return;

            e.preventDefault();
            closeMobileMenu();
            targetEl.scrollIntoView({
                behavior: prefersReducedMotion ? 'auto' : 'smooth',
                block: 'start',
            });
            if (history.pushState) {
                history.pushState(null, '', '#' + targetId);
            }
        });
    });

    /* ======================================================================
       3. Rastreamento de Seção Ativa via IntersectionObserver (ZERO reflow)
       ====================================================================== */
    const sections = Array.from(document.querySelectorAll('section[data-section]'));
    const navLinks = Array.from(document.querySelectorAll('[data-nav-target]'));
    const chapterDots = Array.from(document.querySelectorAll('[data-chapter]'));

    function setActiveSection(id) {
        if (!id || document.body.getAttribute('data-active-section') === id) return;
        document.body.setAttribute('data-active-section', id);

        navLinks.forEach((link) => {
            link.classList.toggle('is-active', link.getAttribute('data-nav-target') === id);
        });
        chapterDots.forEach((dot) => {
            dot.classList.toggle('is-active', dot.getAttribute('data-chapter') === id);
        });
    }

    if ('IntersectionObserver' in window && sections.length > 0) {
        const secObs = new IntersectionObserver(
            (entries) => {
                for (const entry of entries) {
                    if (entry.isIntersecting) {
                        const secId = entry.target.getAttribute('data-section');
                        if (secId) setActiveSection(secId);
                    }
                }
            },
            { rootMargin: '-38% 0px -52% 0px', threshold: 0 }
        );
        sections.forEach((sec) => secObs.observe(sec));
    }

    /* ======================================================================
       4. Motor de Scroll Ultra-Leve (100% GPU transforms, zero layout thrash)
       ====================================================================== */
    const progressBar = document.getElementById('scrollProgressBar');
    const siteHeader = document.getElementById('siteHeader');
    const heroSection = document.getElementById('hero');
    const heroCenterStack = document.getElementById('heroCenterStack');
    const timeline = document.getElementById('scrollTimeline');
    const timelineFill = document.getElementById('timelineFill');
    const editorialBanner = document.getElementById('editorialCutoutBanner');
    const editorialBannerText = document.getElementById('editorialBannerText');
    const cpuChip3d = document.getElementById('cpuChip3d');
    const cpuScrollPct = document.getElementById('cpuScrollPct');
    const cpuWidget = document.getElementById('cpuWidget');
    let cpuSpinBoost = 0;

    if (cpuWidget) {
        cpuWidget.addEventListener('click', () => {
            cpuSpinBoost += 360;
            onScroll();
            if (window.scrollY > 120) {
                window.scrollTo({
                    top: 0,
                    behavior: prefersReducedMotion ? 'auto' : 'smooth',
                });
            }
        });
    }

    let docScrollable = 1;
    let heroHeight = 700;
    let timelineTop = 0;
    let timelineHeight = 1;
    let timelineInView = false;
    let bannerTop = 0;
    let bannerHeight = 400;
    let bannerInView = false;
    let headerScrolled = false;
    let ticking = false;

    function measureGeometry() {
        docScrollable = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
        if (heroSection) {
            heroHeight = Math.max(480, heroSection.offsetHeight);
        }
        if (timeline) {
            const rect = timeline.getBoundingClientRect();
            timelineTop = rect.top + window.scrollY;
            timelineHeight = Math.max(1, rect.height);
        }
        if (editorialBanner) {
            const rect = editorialBanner.getBoundingClientRect();
            bannerTop = rect.top + window.scrollY;
            bannerHeight = Math.max(240, rect.height);
        }
    }

    if ('IntersectionObserver' in window && timeline) {
        const tlObs = new IntersectionObserver(
            (entries) => {
                timelineInView = entries[0]?.isIntersecting ?? false;
            },
            { rootMargin: '150px 0px 150px 0px' }
        );
        tlObs.observe(timeline);
    }

    if ('IntersectionObserver' in window && editorialBanner) {
        const banObs = new IntersectionObserver(
            (entries) => {
                bannerInView = entries[0]?.isIntersecting ?? false;
            },
            { rootMargin: '120px 0px 120px 0px' }
        );
        banObs.observe(editorialBanner);
    }

    function updateOnScroll() {
        ticking = false;
        const scrollY = window.scrollY || window.pageYOffset;

        // 1. Barra de progresso 100% GPU (scaleX) + rotação 3D do processador
        const progress = Math.min(1, Math.max(0, scrollY / docScrollable));
        if (progressBar) {
            progressBar.style.transform = `scaleX(${progress.toFixed(4)})`;
        }
        if (cpuChip3d && !prefersReducedMotion) {
            const rotY = -28 + progress * 720 + cpuSpinBoost;
            const rotX = 26 + Math.sin(progress * Math.PI * 4) * 34;
            const rotZ = progress * 180;
            cpuChip3d.style.transform = `rotateX(${rotX.toFixed(1)}deg) rotateY(${rotY.toFixed(1)}deg) rotateZ(${rotZ.toFixed(1)}deg)`;
        }
        if (cpuScrollPct) {
            cpuScrollPct.textContent = String(Math.round(progress * 100)).padStart(2, '0') + '%';
        }

        // 2. Estado do header (só toca no DOM quando muda)
        if (siteHeader) {
            const nextScrolled = scrollY > 24;
            if (nextScrolled !== headerScrolled) {
                headerScrolled = nextScrolled;
                siteHeader.classList.toggle('is-scrolled', nextScrolled);
            }
        }

        // 3. Parallax vertical sutil no bloco central da capa (apenas desktop >= 768px)
        if (!prefersReducedMotion && window.innerWidth >= 768 && heroCenterStack && scrollY <= heroHeight + 80) {
            const factor = Math.min(1, Math.max(0, scrollY / heroHeight));
            heroCenterStack.style.transform = `translate3d(0, ${(factor * -26).toFixed(1)}px, 0)`;
        } else if (heroCenterStack && window.innerWidth < 768) {
            heroCenterStack.style.transform = '';
        }

        // 4. Spine da linha do tempo (sem getBoundingClientRect durante scroll!)
        if (timelineFill && (timelineInView || scrollY + window.innerHeight >= timelineTop)) {
            const anchorY = scrollY + window.innerHeight * 0.68;
            const ratio = Math.min(1, Math.max(0, (anchorY - timelineTop) / timelineHeight));
            timelineFill.style.transform = `scaleY(${ratio.toFixed(4)})`;
        }

        // 5. Deslocamento horizontal leve na tipografia atrás do recorte editorial
        if (!prefersReducedMotion && editorialBannerText && bannerInView) {
            const centerOffset = (scrollY + window.innerHeight * 0.5 - (bannerTop + bannerHeight * 0.5)) / window.innerHeight;
            const shiftX = Math.max(-1, Math.min(1, centerOffset)) * -48;
            editorialBannerText.style.transform = `translate3d(${shiftX.toFixed(1)}px, 0, 0) rotate(-2.5deg)`;
        }
    }

    function onScroll() {
        if (!ticking) {
            ticking = true;
            window.requestAnimationFrame(updateOnScroll);
        }
    }

    measureGeometry();
    updateOnScroll();

    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', () => {
        measureGeometry();
        onScroll();
    }, { passive: true });
    window.addEventListener('load', () => {
        measureGeometry();
        updateOnScroll();
    });

    /* ======================================================================
       5. Scroll Reveal + Barras de Habilidade (GPU scaleX) + Contadores
       ====================================================================== */
    // Converte --level: 92% em --level-num: 92 para animação GPU scaleX
    document.querySelectorAll('.skill-bar__fill').forEach((bar) => {
        const raw = bar.style.getPropertyValue('--level') || '85%';
        const num = parseFloat(raw) || 85;
        bar.style.setProperty('--level-num', String(num));
    });

    const revealEls = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window && !prefersReducedMotion) {
        const revealObs = new IntersectionObserver(
            (entries, obs) => {
                for (const entry of entries) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        obs.unobserve(entry.target);
                    }
                }
            },
            { threshold: 0.1, rootMargin: '0px 0px -30px 0px' }
        );
        revealEls.forEach((el) => revealObs.observe(el));
    } else {
        revealEls.forEach((el) => el.classList.add('is-visible'));
    }

    const counterEls = document.querySelectorAll('.counter');
    if (counterEls.length > 0) {
        const animateCounter = (el) => {
            const target = parseInt(el.getAttribute('data-target') || '0', 10);
            if (prefersReducedMotion || target <= 0) {
                el.textContent = String(target);
                return;
            }
            const duration = 900;
            const start = performance.now();
            const step = (now) => {
                const t = Math.min(1, (now - start) / duration);
                const eased = 1 - Math.pow(1 - t, 3);
                el.textContent = String(Math.round(target * eased));
                if (t < 1) requestAnimationFrame(step);
            };
            requestAnimationFrame(step);
        };

        if ('IntersectionObserver' in window) {
            const counterObs = new IntersectionObserver(
                (entries, obs) => {
                    for (const entry of entries) {
                        if (entry.isIntersecting) {
                            animateCounter(entry.target);
                            obs.unobserve(entry.target);
                        }
                    }
                },
                { threshold: 0.35 }
            );
            counterEls.forEach((el) => counterObs.observe(el));
        } else {
            counterEls.forEach(animateCounter);
        }
    }

    /* ======================================================================
       6. Filtro de Categorias de Sistemas
       ====================================================================== */
    const filterPills = document.querySelectorAll('.filter-pill');
    const projectSlides = document.querySelectorAll('#projectsGrid .system-slide');

    filterPills.forEach((pill) => {
        pill.addEventListener('click', () => {
            const selected = pill.getAttribute('data-filter') || 'all';
            filterPills.forEach((btn) => {
                const active = btn === pill;
                btn.classList.toggle('is-active', active);
                btn.setAttribute('aria-selected', String(active));
            });

            projectSlides.forEach((slide) => {
                const cat = slide.getAttribute('data-category');
                const show = selected === 'all' || cat === selected;
                slide.classList.toggle('is-hidden', !show);
                if (show) slide.classList.add('is-visible');
            });

            // Recalcula altura total do documento após filtrar
            measureGeometry();
            onScroll();
        });
    });

    /* ======================================================================
       7. Modal de Prévia Rápida de Sistemas
       ====================================================================== */
    const modal = document.getElementById('projectModal');
    const modalMedia = document.getElementById('modalProjectMedia');
    const modalCat = document.getElementById('modalProjectCategory');
    const modalYear = document.getElementById('modalProjectYear');
    const modalTitle = document.getElementById('modalProjectTitle');
    const modalDesc = document.getElementById('modalProjectDesc');
    const modalHighlights = document.getElementById('modalProjectHighlights');
    const modalTech = document.getElementById('modalProjectTech');
    const modalDetailLink = document.getElementById('modalDetailLink');
    const modalGithubLink = document.getElementById('modalGithubLink');
    const modalDemoLink = document.getElementById('modalDemoLink');

    function closeModal() {
        if (!modal) return;
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    function openModal(data) {
        if (!modal || !data) return;

        modalMedia.innerHTML = '';
        if (data.image) {
            const img = document.createElement('img');
            img.src = data.image;
            img.alt = data.title || 'Prévia do sistema';
            modalMedia.appendChild(img);
        }

        modalCat.textContent = data.categoryLbl || '';
        modalYear.textContent = data.year ? `ANO // ${data.year}` : '';
        modalTitle.textContent = data.title || '';
        modalDesc.textContent = data.description || '';

        modalHighlights.innerHTML = '';
        (data.highlights || []).forEach((item) => {
            const li = document.createElement('li');
            li.textContent = item;
            modalHighlights.appendChild(li);
        });

        modalTech.innerHTML = '';
        (data.tech || []).forEach((tech) => {
            const span = document.createElement('span');
            span.className = 'tech-tag';
            span.textContent = tech;
            modalTech.appendChild(span);
        });

        modalDetailLink.href = data.detailUrl || '#';

        if (data.github) {
            modalGithubLink.href = data.github;
            modalGithubLink.hidden = false;
        } else {
            modalGithubLink.hidden = true;
        }

        if (data.demo) {
            modalDemoLink.href = data.demo;
            modalDemoLink.hidden = false;
        } else {
            modalDemoLink.hidden = true;
        }

        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    document.querySelectorAll('.js-open-project').forEach((btn) => {
        btn.addEventListener('click', () => {
            try {
                const payload = JSON.parse(btn.getAttribute('data-project') || '{}');
                openModal(payload);
            } catch (err) {
                console.error('Erro ao abrir prévia do sistema:', err);
            }
        });
    });

    if (modal) {
        modal.querySelectorAll('[data-close-modal]').forEach((el) => {
            el.addEventListener('click', closeModal);
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeModal();
                closeMobileMenu();
            }
        });
    }

    /* ======================================================================
       8. Formulário de Contato AJAX (CodeIgniter 4 + Refresh CSRF)
       ====================================================================== */
    const contactForm = document.getElementById('contactForm');
    const contactFeedback = document.getElementById('contactFeedback');
    const contactSubmitBtn = document.getElementById('contactSubmitBtn');

    if (contactForm && contactFeedback && contactSubmitBtn) {
        contactForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            contactForm.querySelectorAll('.field-error').forEach((el) => {
                el.textContent = '';
            });
            contactFeedback.className = 'form-feedback';
            contactFeedback.textContent = '';

            const label = contactSubmitBtn.querySelector('.btn-label');
            const originalText = label ? label.textContent : 'Enviar Mensagem';
            contactSubmitBtn.disabled = true;
            if (label) label.textContent = 'Enviando...';

            try {
                const formData = new FormData(contactForm);
                const res = await fetch(contactForm.action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        Accept: 'application/json',
                    },
                    body: formData,
                });

                const json = await res.json();

                if (json.csrfName && json.csrfHash) {
                    const csrfInput = contactForm.querySelector(`input[name="${json.csrfName}"]`);
                    if (csrfInput) csrfInput.value = json.csrfHash;
                }

                if (res.ok && json.ok) {
                    contactFeedback.className = 'form-feedback is-success';
                    contactFeedback.textContent = json.message || 'Mensagem pronta para envio no WhatsApp!';
                    if (json.whatsappUrl) {
                        const waLink = document.createElement('a');
                        waLink.href = json.whatsappUrl;
                        waLink.target = '_blank';
                        waLink.rel = 'noopener noreferrer';
                        waLink.textContent = ' Abrir WhatsApp agora ↗';
                        waLink.style.fontWeight = '700';
                        waLink.style.textDecoration = 'underline';
                        contactFeedback.appendChild(waLink);
                        window.open(json.whatsappUrl, '_blank', 'noopener,noreferrer');
                    }
                    contactForm.reset();
                } else {
                    contactFeedback.className = 'form-feedback is-error';
                    contactFeedback.textContent = json.message || 'Verifique os campos preenchidos.';
                    if (json.errors) {
                        Object.entries(json.errors).forEach(([field, msg]) => {
                            const errEl = contactForm.querySelector(`[data-error-for="${field}"]`);
                            if (errEl) errEl.textContent = String(msg);
                        });
                    }
                }
            } catch (err) {
                contactFeedback.className = 'form-feedback is-error';
                contactFeedback.textContent = 'Não foi possível enviar agora. Tente novamente em instantes.';
            } finally {
                contactSubmitBtn.disabled = false;
                if (label) label.textContent = originalText;
            }
        });
    }
})();
