<!DOCTYPE html>
<html lang="pt-BR" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title><?= esc($pageTitle ?? 'FK developer — Portfólio') ?></title>
    <meta name="description" content="<?= esc($pageDesc ?? 'Portfólio profissional de Felipe Kaio — Desenvolvedor Full-Stack.') ?>">
    <meta property="og:title" content="<?= esc($pageTitle ?? 'FK developer — Portfólio') ?>">
    <meta property="og:description" content="<?= esc($pageDesc ?? '') ?>">
    <meta property="og:type" content="website">
    <link rel="icon" type="image/svg+xml" href="<?= base_url('favicon.svg') ?>?v=1">
    <link rel="alternate icon" href="<?= base_url('favicon.ico') ?>">
    <meta name="theme-color" content="#06080c">

    <!-- Tipografia high-tech (Orbitron + Chakra Petch) + Editorial (Antonio) + Sans + Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Antonio:wght@600;700&family=Chakra+Petch:wght@500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Orbitron:wght@700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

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

    <link rel="stylesheet" href="<?= base_url('assets/css/portfolio.css') ?>?v=10">
    <?= $this->renderSection('head') ?>
</head>
<body class="studio-body" data-active-section="hero">

    <!-- Barra de progresso de leitura (GPU transform: scaleX, zero reflow) -->
    <div class="scroll-progress-track" aria-hidden="true">
        <div class="scroll-progress-bar" id="scrollProgressBar"></div>
    </div>

    <!-- Header arquitetônico sólido (sem translucidez / sem blur pesado) -->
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
                <?php if (! empty($profile['whatsapp'])): ?>
                    <a href="https://wa.me/<?= esc($profile['whatsapp']) ?>" target="_blank" rel="noopener noreferrer">WhatsApp</a>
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

    <!-- Modelo 3D interativo de Processador (rotaciona via GPU conforme o scroll) -->
    <button
        type="button"
        class="cpu-widget no-print"
        id="cpuWidget"
        aria-label="Processador 3D interativo — clique para voltar ao topo"
        title="FK-85 CPU • Role para girar ou clique para voltar ao topo"
    >
        <span class="cpu-scene" aria-hidden="true">
            <span class="cpu-chip" id="cpuChip3d">
                <!-- Face superior (Die + trilhas PCB) -->
                <span class="cpu-face cpu-face--top">
                    <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <!-- Pinos laterais -->
                        <path d="M14 2V7M22 2V7M30 2V7M38 2V7M46 2V7M50 2V7" stroke="#2563eb" stroke-width="2" stroke-linecap="square"/>
                        <path d="M14 57V62M22 57V62M30 57V62M38 57V62M46 57V62M50 57V62" stroke="#2563eb" stroke-width="2" stroke-linecap="square"/>
                        <path d="M2 14H7M2 22H7M2 30H7M2 38H7M2 46H7M2 50H7" stroke="#2563eb" stroke-width="2" stroke-linecap="square"/>
                        <path d="M57 14H62M57 22H62M57 30H62M57 38H62M57 46H62M57 50H62" stroke="#2563eb" stroke-width="2" stroke-linecap="square"/>
                        <!-- Substrato interno -->
                        <rect x="8" y="8" width="48" height="48" rx="3" fill="#0c1017" stroke="#293750" stroke-width="1.5"/>
                        <!-- Trilhas -->
                        <path d="M18 18L22 22M46 18L42 22M18 46L22 42M46 46L42 42" stroke="#2563eb" stroke-width="1.4"/>
                        <!-- Die central de silício -->
                        <rect x="20" y="20" width="24" height="24" rx="2" fill="#111722" stroke="#2563eb" stroke-width="1.8"/>
                        <!-- Ícone </> no núcleo -->
                        <path d="M28 28L24.5 32L28 36M36 28L39.5 32L36 36M33 27L31 37" stroke="#f3f5f8" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        <!-- Marcador de orientação Pino 1 -->
                        <polygon points="11,11 16,11 11,16" fill="#2563eb"/>
                    </svg>
                </span>
                <!-- Face inferior (Matriz de contatos BGA) -->
                <span class="cpu-face cpu-face--bottom">
                    <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="6" y="6" width="52" height="52" rx="3" fill="#090d14" stroke="#2563eb" stroke-width="1.5"/>
                        <g fill="#3b82f6">
                            <rect x="13" y="13" width="4" height="4"/><rect x="22" y="13" width="4" height="4"/><rect x="31" y="13" width="4" height="4"/><rect x="40" y="13" width="4" height="4"/><rect x="47" y="13" width="4" height="4"/>
                            <rect x="13" y="22" width="4" height="4"/><rect x="47" y="22" width="4" height="4"/>
                            <rect x="13" y="31" width="4" height="4"/><rect x="47" y="31" width="4" height="4"/>
                            <rect x="13" y="40" width="4" height="4"/><rect x="47" y="40" width="4" height="4"/>
                            <rect x="13" y="47" width="4" height="4"/><rect x="22" y="47" width="4" height="4"/><rect x="31" y="47" width="4" height="4"/><rect x="40" y="47" width="4" height="4"/><rect x="47" y="47" width="4" height="4"/>
                        </g>
                        <rect x="23" y="23" width="18" height="18" rx="1.5" fill="#111722" stroke="#293750" stroke-width="1.2"/>
                    </svg>
                </span>
                <!-- 4 Bordas volumétricas da pastilha PCB -->
                <span class="cpu-face cpu-face--front"></span>
                <span class="cpu-face cpu-face--back"></span>
                <span class="cpu-face cpu-face--left"></span>
                <span class="cpu-face cpu-face--right"></span>
            </span>
        </span>
        <span class="cpu-widget__readout">
            <span class="cpu-widget__id">FK-85</span>
            <span class="cpu-widget__pct" id="cpuScrollPct">00%</span>
        </span>
    </button>

    <script src="<?= base_url('assets/js/portfolio.js') ?>?v=6" defer></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
