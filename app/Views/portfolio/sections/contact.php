<!-- TELA 06: CONTACT — FORMULÁRIO FUNCIONAL EM CODEIGNITER 4 + REDES SOCIAIS -->
<section class="studio-section section-contact" id="contato" data-section="contato">
    <div class="container">
        <div class="contact-layout">

            <div class="contact-info reveal">
                <span class="chapter-tag">04 / GET IN TOUCH</span>
                <h2 class="display-title">VAMOS CONSTRUIR ALGO INCRÍVEL?</h2>
                <p class="section-subtitle">
                    Tem um projeto, vaga ou ideia de sistema? Envie uma mensagem direta pelo formulário ou conecte-se pelas minhas redes.
                </p>

                <div class="contact-cards">
                    <a href="mailto:<?= esc($profile['email']) ?>" class="contact-card" data-spotlight>
                        <span class="mono-label">E-MAIL DIRETO</span>
                        <strong><?= esc($profile['email']) ?></strong>
                        <span class="contact-card__hint">Clique para enviar e-mail &nearr;</span>
                    </a>

                    <?php if (! empty($profile['github'])): ?>
                        <a href="<?= esc($profile['github']) ?>" target="_blank" rel="noopener noreferrer" class="contact-card" data-spotlight>
                            <span class="mono-label">GITHUB</span>
                            <strong>github.com/felipe-kaio</strong>
                            <span class="contact-card__hint">Código-fonte e repositórios &nearr;</span>
                        </a>
                    <?php endif; ?>

                    <?php if (! empty($profile['linkedin'])): ?>
                        <a href="<?= esc($profile['linkedin']) ?>" target="_blank" rel="noopener noreferrer" class="contact-card" data-spotlight>
                            <span class="mono-label">LINKEDIN</span>
                            <strong>Felipe Kaio</strong>
                            <span class="contact-card__hint">Perfil profissional &amp; networking &nearr;</span>
                        </a>
                    <?php endif; ?>

                    <?php if (! empty($profile['whatsapp'])): ?>
                        <a href="https://wa.me/<?= esc($profile['whatsapp']) ?>" target="_blank" rel="noopener noreferrer" class="contact-card" data-spotlight>
                            <span class="mono-label">WHATSAPP</span>
                            <strong>Conversa rápida</strong>
                            <span class="contact-card__hint">Iniciar atendimento &nearr;</span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="contact-form-wrap reveal">
                <?php
                    $flashSuccess = session()->getFlashdata('contact_success');
                    $flashErrMsg  = session()->getFlashdata('contact_error_message');
                    $flashErrors  = session()->getFlashdata('contact_errors') ?? [];
                ?>
                <form
                    action="<?= site_url('contato') ?>"
                    method="post"
                    class="contact-form"
                    id="contactForm"
                    novalidate
                >
                    <?= csrf_field() ?>

                    <!-- Campo honeypot anti-spam invisível -->
                    <div class="hp-field" aria-hidden="true">
                        <label for="website">Website</label>
                        <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="form-feedback <?= $flashSuccess ? 'is-success' : ($flashErrMsg ? 'is-error' : '') ?>" id="contactFeedback" role="status" aria-live="polite">
                        <?= esc($flashSuccess ?: ($flashErrMsg ?: '')) ?>
                    </div>

                    <div class="form-row">
                        <div class="form-field">
                            <label for="contactName">Nome</label>
                            <input type="text" id="contactName" name="name" value="<?= esc(old('name')) ?>" placeholder="Seu nome completo" required>
                            <span class="field-error" data-error-for="name"><?= esc($flashErrors['name'] ?? '') ?></span>
                        </div>

                        <div class="form-field">
                            <label for="contactEmail">E-mail</label>
                            <input type="email" id="contactEmail" name="email" value="<?= esc(old('email')) ?>" placeholder="voce@exemplo.com" required>
                            <span class="field-error" data-error-for="email"><?= esc($flashErrors['email'] ?? '') ?></span>
                        </div>
                    </div>

                    <div class="form-field">
                        <label for="contactSubject">Assunto</label>
                        <input type="text" id="contactSubject" name="subject" value="<?= esc(old('subject')) ?>" placeholder="Ex.: Projeto web, sistema sob medida ou oportunidade" required>
                        <span class="field-error" data-error-for="subject"><?= esc($flashErrors['subject'] ?? '') ?></span>
                    </div>

                    <div class="form-field">
                        <label for="contactMessage">Mensagem</label>
                        <textarea id="contactMessage" name="message" rows="5" placeholder="Conte um pouco sobre sua necessidade, prazo ou proposta..." required><?= esc(old('message')) ?></textarea>
                        <span class="field-error" data-error-for="message"><?= esc($flashErrors['message'] ?? '') ?></span>
                    </div>

                    <button type="submit" class="btn btn--primary btn--full" id="contactSubmitBtn">
                        <span class="btn-label">Enviar Mensagem</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="22" y1="2" x2="11" y2="13"></line>
                            <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                        </svg>
                    </button>
                </form>
            </div>

        </div>
    </div>
</section>

<!-- TELA 07: CURRICULUM VITAE — SEÇÃO FINAL DEDICADA AO CURRÍCULO COM PRÉVIA E DOWNLOAD PDF -->
<section class="studio-section section-resume" id="curriculo" data-section="curriculo">
    <div class="container">
        <div class="resume-showcase reveal" data-spotlight>
            <div class="resume-showcase__copy">
                <span class="chapter-tag">05 / CURRICULUM VITAE</span>
                <h2 class="display-title">MEU CURRÍCULO</h2>
                <p class="section-subtitle">
                    Confira o resumo completo da minha formação, experiência técnica, stack principal e projetos realizados — pronto para visualização online ou download em PDF.
                </p>

                <ul class="resume-checklist">
                    <li>Resumo executivo &amp; foco em PHP 8.5, CodeIgniter 4 e Full-Stack</li>
                    <li>Histórico de projetos, stack técnica e competências</li>
                    <li>Formato limpo, otimizado para recrutadores e impressão em PDF</li>
                </ul>

                <div class="resume-showcase__actions">
                    <a href="<?= site_url('curriculo') ?>" class="btn btn--primary">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                        <span>Visualizar Currículo</span>
                    </a>
                    <a href="<?= site_url('curriculo') ?>?print=1" class="btn btn--outline">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="7 10 12 15 17 10"></polyline>
                            <line x1="12" y1="15" x2="12" y2="3"></line>
                        </svg>
                        <span>Baixar PDF</span>
                    </a>
                </div>
            </div>

            <!-- Prévia flutuante do documento de currículo em estúdio dark -->
            <div class="resume-paper-stage" aria-hidden="true">
                <div class="resume-paper-card">
                    <div class="resume-paper-card__top">
                        <div>
                            <span class="resume-paper-card__tag">CURRICULUM VITAE</span>
                            <h3><?= esc($profile['name']) ?></h3>
                            <p><?= esc($profile['role']) ?></p>
                        </div>
                        <span class="resume-paper-card__badge">PDF</span>
                    </div>

                    <div class="resume-paper-card__section">
                        <span>RESUMO</span>
                        <p><?= esc($profile['aboutLead']) ?></p>
                    </div>

                    <div class="resume-paper-card__section">
                        <span>STACK PRINCIPAL</span>
                        <div class="resume-paper-card__chips">
                            <span>PHP 8.5</span>
                            <span>CodeIgniter 4</span>
                            <span>MySQL</span>
                            <span>JavaScript</span>
                            <span>CSS3</span>
                            <span>Git</span>
                        </div>
                    </div>

                    <div class="resume-paper-card__section">
                        <span>EXPERIÊNCIA</span>
                        <?php foreach (array_slice($timeline, 0, 2) as $tItem): ?>
                            <div class="resume-paper-card__row">
                                <strong><?= esc($tItem['title']) ?></strong>
                                <small><?= esc($tItem['period']) ?></small>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
