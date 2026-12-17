<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="studio-section project-detail-page">
    <div class="container">
        <a href="<?= site_url('/') ?>#sistemas" class="back-link reveal">
            &larr; Voltar para todos os sistemas
        </a>

        <header class="project-detail-hero reveal">
            <div class="project-detail-hero__meta">
                <span class="chip chip--accent"><?= esc($project['categoryLbl']) ?></span>
                <span class="mono-label">ANO // <?= esc($project['year']) ?></span>
            </div>
            <h1 class="display-title display-title--detail"><?= esc($project['title']) ?></h1>
            <p class="section-subtitle"><?= esc($project['summary']) ?></p>

            <div class="project-detail-hero__actions">
                <?php if (! empty($project['github'])): ?>
                    <a href="<?= esc($project['github']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn--primary">
                        Ver código no GitHub &nearr;
                    </a>
                <?php endif; ?>
                <?php if (! empty($project['demo'])): ?>
                    <a href="<?= esc($project['demo']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn--outline">
                        Abrir Demo Online &nearr;
                    </a>
                <?php endif; ?>
                <a href="<?= site_url('/') ?>#contato" class="btn btn--ghost">Quero um sistema parecido</a>
            </div>
        </header>

        <?php if (! empty($project['image'])): ?>
            <div class="project-detail-cover reveal">
                <img
                    src="<?= base_url($project['image']) ?>"
                    alt="Telas do sistema <?= esc($project['title']) ?>"
                >
            </div>
        <?php endif; ?>

        <?php if (! empty($project['gallery'])): ?>
            <div class="project-detail-gallery reveal">
                <?php foreach ($project['gallery'] as $photo): ?>
                    <figure class="project-detail-gallery__item">
                        <img
                            src="<?= base_url($photo['src']) ?>"
                            alt="<?= esc($photo['alt']) ?>"
                            loading="lazy"
                        >
                    </figure>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="project-detail-grid">
            <div class="project-detail-main reveal">
                <h2>Visão Geral &amp; Arquitetura</h2>
                <p><?= esc($project['description']) ?></p>

                <h3>Principais Recursos &amp; Decisões Técnicas</h3>
                <ul class="detail-checklist">
                    <?php foreach ($project['highlights'] as $item): ?>
                        <li><?= esc($item) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <aside class="project-detail-side reveal">
                <div class="detail-card" data-spotlight>
                    <span class="mono-label">INDICADORES</span>
                    <div class="detail-metrics">
                        <?php foreach ($project['metrics'] as $metric): ?>
                            <div>
                                <strong><?= esc($metric['value']) ?></strong>
                                <span><?= esc($metric['label']) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="detail-card" data-spotlight>
                    <span class="mono-label">STACK UTILIZADA</span>
                    <div class="tag-row">
                        <?php foreach ($project['tech'] as $tech): ?>
                            <span class="tech-tag"><?= esc($tech) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </aside>
        </div>

        <?php if (! empty($related)): ?>
            <div class="related-block reveal">
                <span class="mono-label">CONTINUE EXPLORANDO</span>
                <h3>Outros Sistemas</h3>
                <div class="related-grid">
                    <?php foreach ($related as $rel): ?>
                        <a href="<?= site_url('projeto/' . $rel['slug']) ?>" class="related-card" data-spotlight>
                            <span class="chip chip--accent"><?= esc($rel['categoryLbl']) ?></span>
                            <h4><?= esc($rel['title']) ?></h4>
                            <p><?= esc($rel['summary']) ?></p>
                            <span class="related-card__cta">Ver sistema &rarr;</span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
<?= $this->endSection() ?>
