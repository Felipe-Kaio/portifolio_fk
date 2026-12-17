<!-- TELA 01: CAPA STUDIO EDITORIAL COM ARTE 3D + TIPOGRAFIA SPLIT PARALLAX -->
<section class="hero-stage" id="hero" data-section="hero">
    <div class="hero-stage__inner container">

        <div class="hero-top-bar reveal">
            <span class="status-pill">
                <span class="status-pill__pulse" aria-hidden="true"></span>
                <?= esc($profile['availability']) ?>
            </span>
            <span class="mono-label">ED. <?= date('Y') ?> // <?= esc(strtoupper($profile['brand'])) ?></span>
        </div>

        <!-- Composição central estilo pôster: PORT [Personagem 3D] FOLIO -->
        <div class="hero-poster" id="heroPoster">
            <div class="hero-word hero-word--left" id="heroWordLeft" aria-hidden="true">PORT</div>

            <div class="hero-character-wrap" id="heroCharacterWrap">
                <div class="hero-character-frame">
                    <span class="frame-corner frame-corner--tl" aria-hidden="true"></span>
                    <span class="frame-corner frame-corner--tr" aria-hidden="true"></span>
                    <span class="frame-corner frame-corner--bl" aria-hidden="true"></span>
                    <span class="frame-corner frame-corner--br" aria-hidden="true"></span>
                    <img
                        src="<?= base_url($profile['heroImage']) ?>?v=2"
                        alt="<?= esc($profile['name']) ?> — Ilustração 3D estilizada de desenvolvedor"
                        class="hero-character-img"
                        width="420"
                        height="560"
                        decoding="async"
                        loading="eager"
                    >
                    <div class="hero-character-tag" aria-hidden="true">
                        <span>FIG. 01</span>
                        <span><?= esc(strtoupper($profile['brand'])) ?></span>
                    </div>
                </div>
            </div>

            <div class="hero-word hero-word--right" id="heroWordRight" aria-hidden="true">FOLIO</div>
        </div>

        <!-- Subtítulo editorial espaçado (referência direta ao estilo do pôster) -->
        <div class="hero-caption reveal">
            <h1 class="sr-only"><?= esc($profile['name']) ?> — <?= esc($profile['role']) ?></h1>
            <div class="hero-roles" aria-hidden="true">
                <span><?= esc(mb_strtoupper($profile['name'])) ?></span>
                <span class="hero-roles__sep"></span>
                <span><?= esc(mb_strtoupper($profile['role'])) ?></span>
            </div>
            <p class="hero-lead"><?= esc($profile['subheadline']) ?></p>

            <div class="hero-ctas">
                <a href="#sistemas" class="btn btn--primary">
                    <span>Explorar Sistemas</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </a>
                <a href="#curriculo" class="btn btn--outline">
                    <span>Ver &amp; Baixar Currículo</span>
                </a>
                <a href="#contato" class="btn btn--ghost">Falar comigo</a>
            </div>
        </div>

        <a href="#indice" class="scroll-cue" aria-label="Rolar para o índice do portfólio">
            <span class="scroll-cue__mouse"><span></span></span>
            <span class="mono-label">SCROLL</span>
        </a>
    </div>
</section>

<!-- TELA 02: ÍNDICE EDITORIAL "CONTENT 01 02 03 04 05" -->
<section class="content-index-band" id="indice" data-section="hero">
    <div class="container">
        <div class="content-index-card reveal">
            <div class="content-index-card__head">
                <span class="mono-label">NAVEGAÇÃO POR CAPÍTULOS</span>
                <h2 class="display-title display-title--sm">CONTENT</h2>
            </div>

            <div class="content-index-grid">
                <a href="#sobre" class="chapter-card" data-spotlight>
                    <span class="chapter-card__num">01</span>
                    <span class="chapter-card__title">SOBRE MIM</span>
                    <span class="chapter-card__sub">Introdução &amp; trajetória</span>
                </a>
                <a href="#habilidades" class="chapter-card" data-spotlight>
                    <span class="chapter-card__num">02</span>
                    <span class="chapter-card__title">HABILIDADES</span>
                    <span class="chapter-card__sub">Stack &amp; especialidades</span>
                </a>
                <a href="#sistemas" class="chapter-card" data-spotlight>
                    <span class="chapter-card__num">03</span>
                    <span class="chapter-card__title">SISTEMAS</span>
                    <span class="chapter-card__sub">Projetos em destaque</span>
                </a>
                <a href="#contato" class="chapter-card" data-spotlight>
                    <span class="chapter-card__num">04</span>
                    <span class="chapter-card__title">CONTATO</span>
                    <span class="chapter-card__sub">Redes &amp; mensagem direta</span>
                </a>
                <a href="#curriculo" class="chapter-card" data-spotlight>
                    <span class="chapter-card__num">05</span>
                    <span class="chapter-card__title">CURRÍCULO</span>
                    <span class="chapter-card__sub">Prévia &amp; download PDF</span>
                </a>
            </div>
        </div>
    </div>
</section>
