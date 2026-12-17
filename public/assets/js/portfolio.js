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
       2. Menu Mobile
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

    /* ======================================================================
       3. Motor de Scroll em 60fps (Barra de progresso, Hero Split Parallax,
          Spine da Linha do Tempo e Iluminação por Capítulo)
       ====================================================================== */
    const progressBar = document.getElementById('scrollProgressBar');
    const siteHeader = document.getElementById('siteHeader');
    const heroWordLeft = document.getElementById('heroWordLeft');
    const heroWordRight = document.getElementById('heroWordRight');
    const heroCharWrap = document.getElementById('heroCharacterWrap');
    const timeline = document.getElementById('scrollTimeline');
    const timelineFill = document.getElementById('timelineFill');
    const sections = Array.from(document.querySelectorAll('[data-section]'));
    const navLinks = Array.from(document.querySelectorAll('[data-nav-target]'));
    const chapterDots = Array.from(document.querySelectorAll('[data-chapter]'));

    let ticking = false;

    function updateOnScroll() {
        ticking = false;
        const scrollY = window.scrollY || window.pageYOffset;
        const docHeight = document.documentElement.scrollHeight - window.innerHeight;
        const progress = docHeight > 0 ? Math.min(1, Math.max(0, scrollY / docHeight)) : 0;

        // Barra de progresso no topo
        if (progressBar) {
            progressBar.style.width = (progress * 100).toFixed(2) + '%';
        }

        // Compactação da navbar flutuante
        if (siteHeader) {
            siteHeader.classList.toggle('is-scrolled', scrollY > 40);
        }

        // Coreografia Split Parallax do Hero ("PORT [Personagem] FOLIO")
        if (!prefersReducedMotion && heroWordLeft && heroWordRight && heroCharWrap) {
            const heroFactor = Math.min(1, scrollY / Math.max(window.innerHeight * 0.85, 500));
            const spread = heroFactor * 95;
            const charLift = heroFactor * -36;
            const charScale = 1 + heroFactor * 0.05;
            const textOpacity = Math.max(0.22, 1 - heroFactor * 0.72);

            heroWordLeft.style.transform = `translate3d(${-spread}px, ${heroFactor * 24}px, 0)`;
            heroWordRight.style.transform = `translate3d(${spread}px, ${heroFactor * 24}px, 0)`;
            heroWordLeft.style.opacity = String(textOpacity);
            heroWordRight.style.opacity = String(textOpacity);
            heroCharWrap.style.transform = `translate3d(0, ${charLift}px, 0) scale(${charScale.toFixed(4)})`;
        }

        // Linha do tempo desenhando proporcionalmente ao scroll
        if (timeline && timelineFill) {
            const rect = timeline.getBoundingClientRect();
            const viewportAnchor = window.innerHeight * 0.68;
            const ratio = Math.min(1, Math.max(0, (viewportAnchor - rect.top) / Math.max(rect.height, 1)));
            timelineFill.style.transform = `scaleY(${ratio.toFixed(4)})`;
        }

        // Capítulo ativo -> altera iluminação ambiente + navbar + trilho lateral
        if (sections.length > 0) {
            let activeId = 'hero';
            const pivot = window.innerHeight * 0.42;

            for (const sec of sections) {
                const rect = sec.getBoundingClientRect();
                if (rect.top <= pivot && rect.bottom >= pivot * 0.4) {
                    activeId = sec.getAttribute('data-section') || activeId;
                }
            }

            if (document.body.getAttribute('data-active-section') !== activeId) {
                document.body.setAttribute('data-active-section', activeId);

                navLinks.forEach((link) => {
                    link.classList.toggle('is-active', link.getAttribute('data-nav-target') === activeId);
                });

                chapterDots.forEach((dot) => {
                    dot.classList.toggle('is-active', dot.getAttribute('data-chapter') === activeId);
                });
            }
        }
    }

    function requestScrollTick() {
        if (!ticking) {
            ticking = true;
            window.requestAnimationFrame(updateOnScroll);
        }
    }

    window.addEventListener('scroll', requestScrollTick, { passive: true });
    window.addEventListener('resize', requestScrollTick, { passive: true });
    updateOnScroll();

    /* ======================================================================
       4. Scroll Reveal + Contadores Numéricos Animados
       ====================================================================== */
    const revealEls = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window && !prefersReducedMotion) {
        const revealObs = new IntersectionObserver(
            (entries, obs) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        obs.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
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
            const duration = 1100;
            const start = performance.now();
            const step = (now) => {
                const t = Math.min(1, (now - start) / duration);
                const eased = 1 - Math.pow(1 - t, 3);
                el.textContent = String(Math.round(target * eased));
                if (t < 1) {
                    requestAnimationFrame(step);
                }
            };
            requestAnimationFrame(step);
        };

        if ('IntersectionObserver' in window) {
            const counterObs = new IntersectionObserver(
                (entries, obs) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            animateCounter(entry.target);
                            obs.unobserve(entry.target);
                        }
                    });
                },
                { threshold: 0.4 }
            );
            counterEls.forEach((el) => counterObs.observe(el));
        } else {
            counterEls.forEach(animateCounter);
        }
    }

    /* ======================================================================
       5. Efeito Spotlight nos Cards com Mouse
       ====================================================================== */
    if (!prefersReducedMotion) {
        document.querySelectorAll('[data-spotlight]').forEach((card) => {
            card.addEventListener('pointermove', (e) => {
                const rect = card.getBoundingClientRect();
                card.style.setProperty('--mx', `${e.clientX - rect.left}px`);
                card.style.setProperty('--my', `${e.clientY - rect.top}px`);
            });
        });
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
                if (show) {
                    slide.classList.add('is-visible');
                }
            });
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

            // Limpa erros anteriores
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

                // Atualiza o token CSRF para permitir novos envios sem recarregar
                if (json.csrfName && json.csrfHash) {
                    const csrfInput = contactForm.querySelector(`input[name="${json.csrfName}"]`);
                    if (csrfInput) csrfInput.value = json.csrfHash;
                }

                if (res.ok && json.ok) {
                    contactFeedback.className = 'form-feedback is-success';
                    contactFeedback.textContent = json.message || 'Mensagem enviada com sucesso!';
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
