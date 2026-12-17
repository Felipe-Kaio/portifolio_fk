<!-- TELA 01: HERO HIGH-TECH CENTRALIZADO + ANIMAÇÃO DE ENTRADA + ELEMENTOS FLUTUANTES -->
<section class="hero-stage" id="hero" data-section="hero">
    <div class="hero-stage__inner container">

        <div class="hero-top-bar hero-enter hero-enter--1">
            <span class="status-pill">
                <span class="status-pill__pulse" aria-hidden="true"></span>
                <?= esc($profile['availability']) ?>
            </span>
            <span class="mono-label">ED. <?= date('Y') ?> // <?= esc(strtoupper($profile['brand'])) ?></span>
        </div>

        <!-- Palco central high-tech com elementos flutuantes nas laterais (desktop) -->
        <div class="hero-tech-stage">

            <!-- Elemento flutuante esquerdo: Card Terminal / Stack -->
            <div class="hero-float hero-float--left" aria-hidden="true">
                <div class="float-card">
                    <div class="float-card__head">
                        <span class="float-card__dot"></span>
                        <span>SYS // RUNTIME</span>
                    </div>
                    <div class="float-card__code">
                        <div><em>&gt;</em> PHP 8.5 · CI4 · Laravel</div>
                        <div><em>&gt;</em> MySQL · PostgreSQL</div>
                        <div><em>&gt;</em> LLMs &amp; QA Ready</div>
                    </div>
                </div>
            </div>

            <!-- Bloco central 100% alinhado ao centro -->
            <div class="hero-center" id="heroCenterStack">
                <div class="hero-kicker hero-enter hero-enter--1" aria-hidden="true">
                    <span>[ 00 // SYSTEM ONLINE ]</span>
                </div>

                <h1 class="hero-tech-title hero-enter hero-enter--2">
                    PORTF<span class="hero-tech-title__accent">Ó</span>LIO
                </h1>

                <div class="hero-accent-rule hero-enter hero-enter--2" aria-hidden="true"></div>

                <p class="hero-author-name hero-enter hero-enter--3">
                    <?= esc(mb_strtoupper($profile['name'])) ?>
                </p>

                <p class="hero-role-line hero-enter hero-enter--4">
                    <span><?= esc(mb_strtoupper($profile['role'])) ?></span><span class="hero-cursor" aria-hidden="true">_</span>
                </p>

                <p class="hero-lead hero-enter hero-enter--4"><?= esc($profile['subheadline']) ?></p>

                <div class="hero-ctas hero-enter hero-enter--5">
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

            <!-- Elemento flutuante direito: Núcleo Geométrico High-Tech -->
            <div class="hero-float hero-float--right" aria-hidden="true">
                <div class="float-core">
                    <svg class="float-core__svg" viewBox="0 0 140 140" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <polygon points="70,8 124,39 124,101 70,132 16,101 16,39" stroke="#1b2434" stroke-width="2"/>
                        <polygon class="float-core__spin" points="70,22 112,46 112,94 70,118 28,94 28,46" stroke="#2563eb" stroke-width="2"/>
                        <rect x="48" y="48" width="44" height="44" rx="4" fill="#0c1017" stroke="#293750" stroke-width="2"/>
                        <path d="M64 62L56 70L64 78M76 62L84 70L76 78M72 60L68 80" stroke="#f3f5f8" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="70" cy="8" r="3.5" fill="#2563eb"/>
                        <circle cx="124" cy="101" r="3.5" fill="#2563eb"/>
                        <circle cx="16" cy="101" r="3.5" fill="#2563eb"/>
                    </svg>
                    <span class="float-core__label">FK // CORE</span>
                </div>
            </div>

        </div>

        <a href="#sobre" class="scroll-cue hero-enter hero-enter--5" aria-label="Rolar para a seção Sobre mim">
            <span class="scroll-cue__mouse"><span></span></span>
            <span class="mono-label">SCROLL</span>
        </a>
    </div>
</section>
