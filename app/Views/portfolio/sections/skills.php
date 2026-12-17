<!-- TELA 04: SKILLS & STACK — HABILIDADES COM CARDS DE ESTÚDIO E BARRAS ANIMADAS NO SCROLL -->
<section class="studio-section section-skills" id="habilidades" data-section="habilidades">
    <div class="container">
        <div class="section-heading section-heading--split reveal">
            <div>
                <span class="chapter-tag">02 / TECHNICAL ARSENAL</span>
                <h2 class="display-title">SKILLS &amp; STACK</h2>
            </div>
            <p class="section-subtitle">
                Base full-stack com PHP (CodeIgniter 4 e Laravel), JavaScript, MySQL e PostgreSQL, combinada com QA, análise de requisitos e desenvolvimento com agentes de IA.
            </p>
        </div>

        <div class="skills-grid">
            <?php foreach ($skillGroups as $gIdx => $group): ?>
                <article class="skill-panel reveal" style="--delay: <?= $gIdx * 100 ?>ms" data-spotlight>
                    <header class="skill-panel__head">
                        <div class="skill-panel__icon" aria-hidden="true">
                            <?php if ($group['icon'] === 'server'): ?>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="2" y="3" width="20" height="7" rx="2"></rect>
                                    <rect x="2" y="14" width="20" height="7" rx="2"></rect>
                                    <line x1="6" y1="6.5" x2="6.01" y2="6.5"></line>
                                    <line x1="6" y1="17.5" x2="6.01" y2="17.5"></line>
                                </svg>
                            <?php elseif ($group['icon'] === 'layout'): ?>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="3" width="18" height="18" rx="2"></rect>
                                    <line x1="3" y1="9" x2="21" y2="9"></line>
                                    <line x1="9" y1="21" x2="9" y2="9"></line>
                                </svg>
                            <?php else: ?>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <ellipse cx="12" cy="5" rx="9" ry="3"></ellipse>
                                    <path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"></path>
                                    <path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"></path>
                                </svg>
                            <?php endif; ?>
                        </div>
                        <div>
                            <span class="mono-label">02.<?= $gIdx + 1 ?></span>
                            <h3><?= esc($group['title']) ?></h3>
                            <p><?= esc($group['subtitle']) ?></p>
                        </div>
                    </header>

                    <div class="skill-bars">
                        <?php foreach ($group['items'] as $skill): ?>
                            <div class="skill-row">
                                <div class="skill-row__top">
                                    <span class="skill-row__name"><?= esc($skill['name']) ?></span>
                                    <span class="mono-label skill-row__pct"><?= (int) $skill['level'] ?>%</span>
                                </div>
                                <div class="skill-bar" role="progressbar" aria-valuenow="<?= (int) $skill['level'] ?>" aria-valuemin="0" aria-valuemax="100" aria-label="<?= esc($skill['name']) ?>">
                                    <div class="skill-bar__fill" style="--level: <?= (int) $skill['level'] ?>%"></div>
                                </div>
                                <span class="skill-row__note"><?= esc($skill['note']) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <?php if (! empty($softSkills)): ?>
            <div class="soft-skills-band reveal">
                <div class="soft-skills-band__head">
                    <span class="mono-label">02.4 // HABILIDADES PROFISSIONAIS</span>
                    <h3>Competências Comportamentais &amp; Fluxo de Trabalho</h3>
                </div>
                <div class="soft-skills-list">
                    <?php foreach ($softSkills as $soft): ?>
                        <span class="soft-skill-item"><?= esc($soft) ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Faixa contínua de tecnologias -->
    <div class="tech-marquee" aria-label="Tecnologias utilizadas">
        <div class="tech-marquee__track">
            <?php for ($loop = 0; $loop < 2; $loop++): ?>
                <div class="tech-marquee__group" <?= $loop === 1 ? 'aria-hidden="true"' : '' ?>>
                    <?php foreach ($marqueeTechs as $tech): ?>
                        <span class="marquee-item">
                            <span class="marquee-dot" aria-hidden="true"></span>
                            <?= esc($tech) ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            <?php endfor; ?>
        </div>
    </div>
</section>
