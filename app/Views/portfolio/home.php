<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

    <!-- Trilho lateral fixo de capítulos (desktop) -->
    <aside class="chapter-rail" aria-label="Progresso das seções">
        <a href="#hero" class="chapter-dot is-active" data-chapter="hero" title="Capa"><span>00</span></a>
        <a href="#sobre" class="chapter-dot" data-chapter="sobre" title="Sobre mim"><span>01</span></a>
        <a href="#habilidades" class="chapter-dot" data-chapter="habilidades" title="Habilidades"><span>02</span></a>
        <a href="#sistemas" class="chapter-dot" data-chapter="sistemas" title="Sistemas"><span>03</span></a>
        <a href="#contato" class="chapter-dot" data-chapter="contato" title="Contato"><span>04</span></a>
        <a href="#curriculo" class="chapter-dot" data-chapter="curriculo" title="Currículo"><span>05</span></a>
    </aside>

    <?= $this->include('portfolio/sections/hero') ?>
    <?= $this->include('portfolio/sections/about') ?>
    <?= $this->include('portfolio/sections/skills') ?>
    <?= $this->include('portfolio/sections/projects') ?>
    <?= $this->include('portfolio/sections/contact') ?>

<?= $this->endSection() ?>

<?= $this->section('modals') ?>
    <!-- Modal de visualização rápida de sistema -->
    <div class="project-modal" id="projectModal" role="dialog" aria-modal="true" aria-labelledby="modalProjectTitle" aria-hidden="true">
        <div class="project-modal__backdrop" data-close-modal></div>
        <div class="project-modal__dialog">
            <button type="button" class="project-modal__close" data-close-modal aria-label="Fechar prévia">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>

            <div class="project-modal__media" id="modalProjectMedia"></div>

            <div class="project-modal__body">
                <div class="project-modal__meta">
                    <span class="chip chip--accent" id="modalProjectCategory"></span>
                    <span class="mono-label" id="modalProjectYear"></span>
                </div>

                <h3 class="project-modal__title" id="modalProjectTitle"></h3>
                <p class="project-modal__desc" id="modalProjectDesc"></p>

                <div class="project-modal__highlights">
                    <h4>Destaques Técnicos</h4>
                    <ul id="modalProjectHighlights"></ul>
                </div>

                <div class="project-modal__tech" id="modalProjectTech"></div>

                <div class="project-modal__actions">
                    <a href="#" class="btn btn--primary" id="modalDetailLink">Ver página completa do sistema</a>
                    <a href="#" target="_blank" rel="noopener noreferrer" class="btn btn--outline" id="modalGithubLink">Repositório GitHub</a>
                    <a href="#" target="_blank" rel="noopener noreferrer" class="btn btn--ghost" id="modalDemoLink" hidden>Abrir Demo</a>
                </div>
            </div>
        </div>
    </div>
<?= $this->endSection() ?>
