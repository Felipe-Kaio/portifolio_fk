<!-- TELA 03: INTRODUCTION — SOBRE MIM & TRAJETÓRIA COM LINHA DO TEMPO ANIMADA NO SCROLL -->
<section class="studio-section section-about" id="sobre" data-section="sobre">
    <div class="container">
        <div class="about-layout">

            <!-- Coluna esquerda fixa (Sticky Storytelling) inspirada no slide INTRODUCTION -->
            <aside class="about-sticky reveal">
                <div class="profile-dossier">
                    <div class="profile-portrait">
                        <img
                            src="<?= base_url($profile['realPhoto'] ?? $profile['heroImage']) ?>"
                            alt="Foto real de <?= esc($profile['fullName'] ?? $profile['name']) ?>"
                            width="720"
                            height="828"
                            decoding="async"
                            loading="lazy"
                        >
                        <div class="profile-portrait__bar">
                            <span>01 // QUEM SOU EU</span>
                            <span><?= esc(strtoupper($profile['location'])) ?></span>
                        </div>
                    </div>

                    <div class="profile-dossier__header">
                        <div class="profile-dossier__id">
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
                        <div class="stat-box" data-spotlight>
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
                        <article class="timeline-item reveal" style="--delay: <?= $idx * 90 ?>ms">
                            <div class="timeline-item__dot" aria-hidden="true"></div>
                            <div class="timeline-item__card" data-spotlight>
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
