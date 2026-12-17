<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="studio-section resume-page">
    <div class="container">
        <div class="resume-toolbar no-print">
            <a href="<?= site_url('/') ?>#curriculo" class="back-link">&larr; Voltar ao portfólio</a>
            <div class="resume-toolbar__actions">
                <button type="button" class="btn btn--primary" id="printResumeBtn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        <polyline points="7 10 12 15 17 10"></polyline>
                        <line x1="12" y1="15" x2="12" y2="3"></line>
                    </svg>
                    <span>Salvar / Baixar em PDF</span>
                </button>
            </div>
        </div>

        <article class="cv-sheet">
            <header class="cv-sheet__header">
                <div class="cv-sheet__identity">
                    <?php if (! empty($profile['realPhoto'])): ?>
                        <img
                            src="<?= base_url($profile['realPhoto']) ?>?v=3"
                            alt="Foto de <?= esc($profile['fullName'] ?? $profile['name']) ?>"
                            class="cv-sheet__avatar"
                            width="84"
                            height="84"
                        >
                    <?php endif; ?>
                    <div>
                        <span class="cv-sheet__eyebrow">CURRICULUM VITAE</span>
                        <h1><?= esc($profile['fullName'] ?? $profile['name']) ?></h1>
                        <p class="cv-sheet__role"><?= esc($profile['role']) ?></p>
                    </div>
                </div>
                <div class="cv-sheet__contact">
                    <span><?= esc($profile['location']) ?></span>
                    <?php if (! empty($profile['phone'])): ?>
                        <span>Telefone / WhatsApp: <?= esc($profile['phone']) ?></span>
                    <?php endif; ?>
                    <span>Email: <?= esc($profile['email']) ?></span>
                    <?php if (! empty($profile['github'])): ?>
                        <span>GitHub: <?= esc($profile['githubHandle'] ?? str_replace(['https://', 'http://'], '', $profile['github'])) ?></span>
                    <?php endif; ?>
                </div>
            </header>

            <section class="cv-section">
                <h2>Objetivo</h2>
                <p><?= esc($profile['objective'] ?? $profile['aboutLead']) ?></p>
            </section>

            <?php if (! empty($education)): ?>
                <section class="cv-section">
                    <h2>Formação Acadêmica</h2>
                    <div class="cv-list">
                        <?php foreach ($education as $edu): ?>
                            <div class="cv-entry">
                                <div class="cv-entry__top">
                                    <h3><?= esc($edu['status']) ?> <?= esc($edu['degree']) ?> (<?= esc($edu['level']) ?>) — <span><?= esc($edu['institution']) ?></span></h3>
                                    <span class="cv-entry__period"><?= esc($edu['period']) ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>

            <section class="cv-section">
                <h2>Habilidades Profissionais &amp; Técnicas</h2>
                <div class="cv-two-cols">
                    <div>
                        <h3 class="cv-col-title">Habilidades Profissionais</h3>
                        <ul class="cv-bullets">
                            <?php foreach ($softSkills ?? [] as $soft): ?>
                                <li><?= esc($soft) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <div>
                        <h3 class="cv-col-title">Habilidades Técnicas</h3>
                        <ul class="cv-bullets">
                            <li>Git &amp; GitHub</li>
                            <li>PHP &amp; JavaScript (JS)</li>
                            <li>CodeIgniter 4 (CI4) &amp; Laravel</li>
                            <li>MySQL &amp; PostgreSQL</li>
                            <li>Manipulação de LLMs &amp; Agentes de IA</li>
                            <li>Análise e levantamento de requisitos &amp; QA</li>
                        </ul>
                    </div>
                </div>
            </section>

            <section class="cv-section">
                <h2>Experiência Profissional &amp; Projetos</h2>
                <div class="cv-list">
                    <?php foreach ($timeline as $item): ?>
                        <?php if (in_array($item['type'], ['Graduação', 'Formação Técnica'], true)) { continue; } ?>
                        <div class="cv-entry">
                            <div class="cv-entry__top">
                                <h3><?= esc($item['title']) ?> — <span><?= esc($item['org']) ?></span></h3>
                                <span class="cv-entry__period"><?= esc($item['period']) ?></span>
                            </div>
                            <p><?= esc($item['description']) ?></p>
                            <?php if (! empty($item['tags'])): ?>
                                <small>Tecnologias / Foco: <?= esc(implode(', ', $item['tags'])) ?></small>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        </article>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    (function () {
        var btn = document.getElementById('printResumeBtn');
        if (btn) {
            btn.addEventListener('click', function () { window.print(); });
        }
        var params = new URLSearchParams(window.location.search);
        if (params.get('print') === '1') {
            window.addEventListener('load', function () {
                setTimeout(function () { window.print(); }, 350);
            });
        }
    })();
</script>
<?= $this->endSection() ?>
