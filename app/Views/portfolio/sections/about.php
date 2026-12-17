<!-- TELA 03: INTRODUCTION — FAIXA EDITORIAL COM RECORTE REAL + SOBRE MIM & TRAJETÓRIA -->
<section class="studio-section section-about" id="sobre" data-section="sobre">

    <!-- FAIXA EDITORIAL ESTILO PÔSTER (foto real séria recortada sem quadrado, sobre tipografia gigante) -->
    <div class="editorial-cutout-banner" id="editorialCutoutBanner">
        <!-- Borda superior rasgada (SVG vetorial leve, zero blur) -->
        <svg class="torn-edge torn-edge--top" viewBox="0 0 1440 72" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0,0 L1440,0 L1440,34 L1382,42 L1315,24 L1248,46 L1176,28 L1102,48 L1030,22 L958,40 L892,18 L820,38 L748,20 L682,36 L608,16 L536,42 L462,24 L388,48 L314,22 L242,44 L172,26 L98,46 L42,28 L0,40 Z" />
        </svg>

        <!-- Metadados discretos de revista no topo da faixa -->
        <div class="editorial-cutout-banner__meta container" aria-hidden="true">
            <span class="mono-label">01 // <?= esc(strtoupper($profile['fullName'] ?? $profile['name'])) ?></span>
            <span class="mono-label"><?= esc(strtoupper($profile['location'])) ?></span>
        </div>

        <!-- Tipografia gigante passando ATRÁS do recorte -->
        <div class="editorial-cutout-banner__type" aria-hidden="true">
            <span class="editorial-cutout-banner__word" id="editorialBannerText">FULL-STACK DEVELOPER</span>
        </div>

        <!-- Foto real séria recortada com contorno angular azul cobalto (sem caixa quadrada) -->
        <div class="editorial-cutout-banner__subject">
            <img
                src="<?= base_url($profile['cutoutPhoto'] ?? $profile['realPhoto']) ?>?v=2"
                alt="Retrato editorial de <?= esc($profile['fullName'] ?? $profile['name']) ?>"
                width="860"
                height="860"
                decoding="async"
                loading="lazy"
            >
        </div>

        <!-- Borda inferior rasgada sobrepondo a base do blazer (igual à referência) -->
        <svg class="torn-edge torn-edge--bottom" viewBox="0 0 1440 72" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0,72 L1440,72 L1440,36 L1375,24 L1308,44 L1236,20 L1162,42 L1088,26 L1018,46 L944,22 L872,38 L798,18 L724,40 L652,20 L578,44 L504,24 L432,42 L358,20 L286,46 L212,26 L138,44 L68,24 L0,38 Z" />
        </svg>
    </div>

    <div class="container about-content-wrap">
        <div class="about-layout">

            <!-- Coluna esquerda fixa: Dossiê profissional + Contadores -->
            <aside class="about-sticky reveal">
                <div class="profile-dossier">
                    <div class="profile-dossier__header">
                        <div class="profile-dossier__id">
                            <span class="mono-label">01 // PERFIL PROFISSIONAL</span>
                            <h3><?= esc($profile['fullName'] ?? $profile['name']) ?></h3>
                            <p><?= esc($profile['role']) ?></p>
                        </div>
                    </div>

                    <div class="profile-dossier__meta">
                        <div class="meta-block">
                            <span class="meta-block__label">HELLO</span>
                            <p><?= esc($profile['aboutLead']) ?></p>
                        </div>

                        <div class="meta-grid">
                            <div class="meta-item">
                                <span class="meta-block__label">CONTATO</span>
                                <a href="mailto:<?= esc($profile['email']) ?>"><?= esc($profile['email']) ?></a>
                            </div>
                            <?php if (! empty($profile['phone'])): ?>
                                <div class="meta-item">
                                    <span class="meta-block__label">TELEFONE / WHATSAPP</span>
                                    <a href="https://wa.me/<?= esc($profile['whatsapp']) ?>" target="_blank" rel="noopener noreferrer"><?= esc($profile['phone']) ?></a>
                                </div>
                            <?php endif; ?>
                            <div class="meta-item">
                                <span class="meta-block__label">LOCALIZAÇÃO</span>
                                <span><?= esc($profile['location']) ?></span>
                            </div>
                            <?php if (! empty($education)): ?>
                                <div class="meta-item">
                                    <span class="meta-block__label">FORMAÇÃO</span>
                                    <span><?= esc($education[0]['degree']) ?> — <?= esc($education[0]['institution']) ?> (<?= esc($education[0]['period']) ?>)</span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="meta-socials">
                            <?php if (! empty($profile['github'])): ?>
                                <a href="<?= esc($profile['github']) ?>" target="_blank" rel="noopener noreferrer" class="social-pill">GitHub</a>
                            <?php endif; ?>
                            <?php if (! empty($profile['whatsapp'])): ?>
                                <a href="https://wa.me/<?= esc($profile['whatsapp']) ?>" target="_blank" rel="noopener noreferrer" class="social-pill">WhatsApp</a>
                            <?php endif; ?>
                            <a href="<?= site_url('curriculo') ?>" class="social-pill social-pill--accent">Currículo PDF</a>
                        </div>
                    </div>
                </div>

                <!-- Contadores animados ao entrar na viewport -->
                <div class="stats-grid">
                    <?php foreach ($stats as $stat): ?>
                        <div class="stat-box">
                            <div class="stat-box__val">
                                <span class="counter" data-target="<?= (int) $stat['value'] ?>">0</span><span class="stat-box__suffix"><?= esc($stat['suffix']) ?></span>
                            </div>
                            <span class="stat-box__label"><?= esc($stat['label']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </aside>

            <!-- Coluna direita: Narrativa + Linha do tempo com spine que desenha no scroll -->
            <div class="about-narrative">
                <div class="section-heading reveal">
                    <span class="chapter-tag">01 / INTRODUCTION</span>
                    <h2 class="display-title">INTRODUCTION</h2>
                    <p class="section-subtitle">Quem sou, como construo software e a evolução da minha jornada técnica.</p>
                </div>

                <div class="about-copy reveal">
                    <?php foreach ($profile['aboutBody'] as $paragraph): ?>
                        <p><?= esc($paragraph) ?></p>
                    <?php endforeach; ?>
                </div>

                <div class="timeline-header reveal">
                    <span class="mono-label">EXPERIENCE &amp; EDUCATION</span>
                    <h3>Trajetória &amp; Formação</h3>
                </div>

                <div class="timeline" id="scrollTimeline">
                    <div class="timeline__track" aria-hidden="true">
                        <div class="timeline__fill" id="timelineFill"></div>
                    </div>

                    <?php foreach ($timeline as $idx => $item): ?>
                        <article class="timeline-item reveal" style="--delay: <?= $idx * 80 ?>ms">
                            <div class="timeline-item__dot" aria-hidden="true"></div>
                            <div class="timeline-item__card">
                                <div class="timeline-item__top">
                                    <span class="chip chip--accent"><?= esc($item['type']) ?></span>
                                    <span class="mono-label"><?= esc($item['period']) ?></span>
                                </div>
                                <h4><?= esc($item['title']) ?></h4>
                                <span class="timeline-item__org"><?= esc($item['org']) ?></span>
                                <p><?= esc($item['description']) ?></p>
                                <div class="tag-row">
                                    <?php foreach ($item['tags'] as $tag): ?>
                                        <span class="tech-tag"><?= esc($tag) ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>

        </div>
    </div>
</section>
