<!DOCTYPE html>
<html lang="pt-BR" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($pageTitle ?? 'FK.dev — Portfólio') ?></title>
    <meta name="description" content="<?= esc($pageDesc ?? 'Portfólio profissional de Felipe Kaio — Desenvolvedor Full-Stack.') ?>">
    <meta property="og:title" content="<?= esc($pageTitle ?? 'FK.dev — Portfólio') ?>">
    <meta property="og:description" content="<?= esc($pageDesc ?? '') ?>">
    <meta property="og:type" content="website">
    <link rel="icon" href="<?= base_url('favicon.ico') ?>">

    <!-- Tipografia editorial condensada + Sans moderna + Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Antonio:wght@400;600;700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Aplica tema salvo antes do primeiro paint -->
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('fk_theme');
                if (saved === 'light' || saved === 'dark') {
                    document.documentElement.setAttribute('data-theme', saved);
                }
            } catch (e) {}
        })();
    </script>

    <link rel="stylesheet" href="<?= base_url('assets/css/portfolio.css') ?>">
    <?= $this->renderSection('head') ?>
</head>
<body class="studio-body" data-active-section="hero">

    <!-- Barra de progresso de leitura no topo -->
    <div class="scroll-progress-track" aria-hidden="true">
        <div class="scroll-progress-bar" id="scrollProgressBar"></div>
    </div>

    <!-- Iluminação volumétrica de estúdio que reage ao scroll -->
    <div class="studio-atmosphere" aria-hidden="true">
        <div class="studio-beam studio-beam--primary"></div>
        <div class="studio-beam studio-beam--secondary"></div>
        <div class="studio-vignette"></div>
        <div class="studio-grain"></div>
    </div>

    <!-- Navbar flutuante que se adapta ao scroll -->
    <header class="site-header" id="siteHeader">
        <div class="nav-shell">
            <a href="<?= site_url('/') ?>" class="brand-mark" aria-label="Início <?= esc($profile['brand']) ?>">
                <span class="brand-dot" aria-hidden="true"></span>
                <span class="brand-text"><?= esc($profile['brand']) ?></span>
            </a>

            <nav class="nav-links" aria-label="Navegação principal">
                <a href="<?= site_url('/') ?>#sobre" class="nav-link" data-nav-target="sobre"><span>01</span> Sobre</a>
                <a href="<?= site_url('/') ?>#habilidades" class="nav-link" data-nav-target="habilidades"><span>02</span> Habilidades</a>
                <a href="<?= site_url('/') ?>#sistemas" class="nav-link" data-nav-target="sistemas"><span>03</span> Sistemas</a>
                <a href="<?= site_url('/') ?>#contato" class="nav-link" data-nav-target="contato"><span>04</span> Contato</a>
                <a href="<?= site_url('/') ?>#curriculo" class="nav-link" data-nav-target="curriculo"><span>05</span> Currículo</a>
            </nav>

            <div class="nav-actions">
                <button type="button" class="icon-btn theme-toggle" id="themeToggle" aria-label="Alternar tema claro/escuro" title="Alternar tema">
                    <svg class="icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="4"></circle>
                        <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"></path>
                    </svg>
                    <svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                    </svg>
                </button>

                <a href="<?= site_url('curriculo') ?>" class="btn btn--sm btn--outline nav-cv-btn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        <polyline points="7 10 12 15 17 10"></polyline>
                        <line x1="12" y1="15" x2="12" y2="3"></line>
                    </svg>
                    <span>CV PDF</span>
                </a>

                <button type="button" class="icon-btn mobile-menu-btn" id="mobileMenuBtn" aria-label="Abrir menu" aria-expanded="false" aria-controls="mobileDrawer">
                    <span></span><span></span>
                </button>
            </div>
        </div>
    </header>

    <!-- Menu mobile -->
    <div class="mobile-drawer" id="mobileDrawer" aria-hidden="true">
        <div class="mobile-drawer__panel">
            <a href="<?= site_url('/') ?>#sobre" class="mobile-drawer__link"><span>01</span> Sobre mim</a>
            <a href="<?= site_url('/') ?>#habilidades" class="mobile-drawer__link"><span>02</span> Habilidades</a>
            <a href="<?= site_url('/') ?>#sistemas" class="mobile-drawer__link"><span>03</span> Principais Sistemas</a>
            <a href="<?= site_url('/') ?>#contato" class="mobile-drawer__link"><span>04</span> Contato</a>
            <a href="<?= site_url('/') ?>#curriculo" class="mobile-drawer__link"><span>05</span> Currículo &amp; PDF</a>
            <div class="mobile-drawer__cta">
                <a href="<?= site_url('curriculo') ?>" class="btn btn--primary btn--full">Ver / Baixar Currículo</a>
            </div>
        </div>
    </div>

    <main id="mainContent">
        <?= $this->renderSection('content') ?>
    </main>

    <footer class="site-footer">
        <div class="container footer-grid">
            <div class="footer-brand">
                <span class="brand-text"><?= esc($profile['brand']) ?></span>
                <p><?= esc($profile['name']) ?> — <?= esc($profile['role']) ?>. Feito com PHP 8.5 &amp; CodeIgniter 4.</p>
            </div>
            <div class="footer-links">
                <?php if (! empty($profile['github'])): ?>
                    <a href="<?= esc($profile['github']) ?>" target="_blank" rel="noopener noreferrer">GitHub</a>
                <?php endif; ?>
                <?php if (! empty($profile['linkedin'])): ?>
                    <a href="<?= esc($profile['linkedin']) ?>" target="_blank" rel="noopener noreferrer">LinkedIn</a>
                <?php endif; ?>
                <a href="mailto:<?= esc($profile['email']) ?>">E-mail</a>
                <a href="<?= site_url('curriculo') ?>">Currículo</a>
            </div>
            <div class="footer-copy">
                <span>&copy; <?= date('Y') ?> <?= esc($profile['name']) ?>. Todos os direitos reservados.</span>
            </div>
        </div>
    </footer>

    <?= $this->renderSection('modals') ?>

    <script src="<?= base_url('assets/js/portfolio.js') ?>" defer></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
