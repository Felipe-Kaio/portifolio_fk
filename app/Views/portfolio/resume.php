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
                <div>
                    <span class="cv-sheet__eyebrow">CURRICULUM VITAE</span>
                    <h1><?= esc($profile['name']) ?></h1>
                    <p class="cv-sheet__role"><?= esc($profile['role']) ?></p>
                </div>
                <div class="cv-sheet__contact">
                    <span><?= esc($profile['email']) ?></span>
                    <span><?= esc($profile['location']) ?></span>
                    <?php if (! empty($profile['github'])): ?>
                        <span><?= esc(str_replace(['https://', 'http://'], '', $profile['github'])) ?></span>
                    <?php endif; ?>
                    <?php if (! empty($profile['linkedin'])): ?>
                        <span><?= esc(str_replace(['https://', 'http://'], '', $profile['linkedin'])) ?></span>
                    <?php endif; ?>
                </div>
            </header>

            <section class="cv-section">
                <h2>Resumo Profissional</h2>
                <p><?= esc($profile['aboutLead']) ?></p>
                <?php foreach ($profile['aboutBody'] as $p): ?>
                    <p><?= esc($p) ?></p>
                <?php endforeach; ?>
            </section>

            <section class="cv-section">
                <h2>Experiência &amp; Formação</h2>
                <div class="cv-list">
                    <?php foreach ($timeline as $item): ?>
                        <div class="cv-entry">
                            <div class="cv-entry__top">
                                <h3><?= esc($item['title']) ?> — <span><?= esc($item['org']) ?></span></h3>
                                <span class="cv-entry__period"><?= esc($item['period']) ?></span>
                            </div>
                            <p><?= esc($item['description']) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="cv-section">
                <h2>Competências Técnicas</h2>
                <div class="cv-skills-grid">
                    <?php foreach ($skillGroups as $group): ?>
                        <div class="cv-skill-group">
                            <h3><?= esc($group['title']) ?></h3>
                            <p><?= esc(implode(' • ', array_column($group['items'], 'name'))) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="cv-section">
                <h2>Principais Sistemas Desenvolvidos</h2>
                <div class="cv-list">
                    <?php foreach ($projects as $project): ?>
                        <div class="cv-entry">
                            <div class="cv-entry__top">
                                <h3><?= esc($project['title']) ?></h3>
                                <span class="cv-entry__period"><?= esc($project['year']) ?></span>
                            </div>
                            <p><?= esc($project['summary']) ?></p>
                            <small>Stack: <?= esc(implode(', ', $project['tech'])) ?></small>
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
