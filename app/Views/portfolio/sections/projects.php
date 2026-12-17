<!-- TELA 05: FEATURED SYSTEMS — TELAS DE APRESENTAÇÃO DOS PRINCIPAIS SISTEMAS -->
<section class="studio-section section-projects" id="sistemas" data-section="sistemas">
    <div class="container">
        <div class="section-heading section-heading--split reveal">
            <div>
                <span class="chapter-tag">03 / FEATURED SYSTEMS</span>
                <h2 class="display-title">PRINCIPAIS SISTEMAS</h2>
            </div>
            <p class="section-subtitle">
                Sistemas web, APIs e interfaces construídos com foco em arquitetura limpa, visual marcante e performance real. Clique em qualquer sistema para ver a prévia completa ou o estudo de caso.
            </p>
        </div>

        <!-- Filtros por categoria -->
        <div class="filter-bar reveal" role="tablist" aria-label="Filtrar sistemas por categoria">
            <?php foreach ($categories as $catKey => $catLabel): ?>
                <button
                    type="button"
                    class="filter-pill <?= $catKey === 'all' ? 'is-active' : '' ?>"
                    data-filter="<?= esc($catKey) ?>"
                    role="tab"
                    aria-selected="<?= $catKey === 'all' ? 'true' : 'false' ?>"
                >
                    <?= esc($catLabel) ?>
                </button>
            <?php endforeach; ?>
        </div>

        <!-- Grade de slides de apresentação de sistemas -->
        <div class="systems-showcase" id="projectsGrid">
            <?php foreach ($projects as $pIdx => $project): ?>
                <?php
                    $detailUrl = site_url('projeto/' . $project['slug']);
                    $imgUrl    = ! empty($project['image']) ? base_url($project['image']) : '';
                    $modalPayload = json_encode([
                        'title'       => $project['title'],
                        'categoryLbl' => $project['categoryLbl'],
                        'year'        => $project['year'],
                        'description' => $project['description'],
                        'highlights'  => $project['highlights'],
                        'tech'        => $project['tech'],
                        'github'      => $project['github'],
                        'demo'        => $project['demo'],
                        'detailUrl'   => $detailUrl,
                        'image'       => $imgUrl,
                        'accent'      => $project['accent'],
                    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                ?>
                <article
                    class="system-slide <?= $pIdx % 2 === 1 ? 'system-slide--reverse' : '' ?> reveal"
                    data-category="<?= esc($project['category']) ?>"
                    data-accent="<?= esc($project['accent']) ?>"
                    data-spotlight
                >
                    <!-- Lado visual (Mockup de tela do sistema em estúdio dark) -->
                    <div class="system-slide__visual">
                        <div class="system-slide__badge">
                            <span class="mono-label">SYS // 0<?= $pIdx + 1 ?></span>
                        </div>

                        <?php if ($imgUrl !== ''): ?>
                            <img
                                src="<?= esc($imgUrl) ?>"
                                alt="Mockup das telas do sistema <?= esc($project['title']) ?>"
                                class="system-slide__img"
                                loading="lazy"
                            >
                        <?php else: ?>
                            <!-- Mockup interativo em código para o próprio portfólio FK developer -->
                            <div class="code-mockup" aria-hidden="true">
                                <div class="code-mockup__bar">
                                    <span></span><span></span><span></span>
                                    <em>portifolio_fk // CodeIgniter 4.7.7</em>
                                </div>
                                <div class="code-mockup__body">
                                    <pre><code><span class="tk-kw">namespace</span> App\Controllers;

<span class="tk-kw">final class</span> <span class="tk-cls">Portfolio</span> <span class="tk-kw">extends</span> BaseController
{
    <span class="tk-kw">public function</span> <span class="tk-fn">index</span>(): <span class="tk-type">string</span>
    {
        <span class="tk-kw">return</span> view(<span class="tk-str">'portfolio/home'</span>, [
            <span class="tk-str">'runtime'</span>   =&gt; <span class="tk-str">'PHP 8.5'</span>,
            <span class="tk-str">'framework'</span> =&gt; <span class="tk-str">'CodeIgniter 4.7'</span>,
            <span class="tk-str">'scrollFX'</span>  =&gt; <span class="tk-bool">true</span>,
        ]);
    }
}</code></pre>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Lado editorial (Detalhes, métricas e ações) -->
                    <div class="system-slide__content">
                        <div class="system-slide__meta">
                            <span class="chip chip--accent"><?= esc($project['categoryLbl']) ?></span>
                            <span class="mono-label"><?= esc($project['year']) ?></span>
                        </div>

                        <h3 class="system-slide__title"><?= esc($project['title']) ?></h3>
                        <p class="system-slide__summary"><?= esc($project['summary']) ?></p>

                        <ul class="system-slide__bullets">
                            <?php foreach (array_slice($project['highlights'], 0, 3) as $bullet): ?>
                                <li><?= esc($bullet) ?></li>
                            <?php endforeach; ?>
                        </ul>

                        <div class="system-metrics">
                            <?php foreach ($project['metrics'] as $metric): ?>
                                <div class="system-metric">
                                    <strong><?= esc($metric['value']) ?></strong>
                                    <span><?= esc($metric['label']) ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="tag-row">
                            <?php foreach ($project['tech'] as $tech): ?>
                                <span class="tech-tag"><?= esc($tech) ?></span>
                            <?php endforeach; ?>
                        </div>

                        <div class="system-slide__actions">
                            <button
                                type="button"
                                class="btn btn--primary btn--sm js-open-project"
                                data-project="<?= esc($modalPayload, 'attr') ?>"
                            >
                                Prévia rápida
                            </button>
                            <a href="<?= esc($detailUrl) ?>" class="btn btn--outline btn--sm">
                                Ver detalhes
                            </a>
                            <?php if (! empty($project['github'])): ?>
                                <a href="<?= esc($project['github']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn--ghost btn--sm">
                                    GitHub &nearr;
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
