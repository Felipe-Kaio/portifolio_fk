<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Fonte única de dados do portfólio (fácil de editar e pronta para migrar para MySQL no futuro).
 */
class PortfolioData extends BaseConfig
{
    /**
     * Informações principais do perfil.
     *
     * @var array<string, mixed>
     */
    public array $profile = [
        'name'          => 'Felipe Kaio',
        'brand'         => 'FK.dev',
        'initials'      => 'FK',
        'role'          => 'Desenvolvedor Full-Stack',
        'headline'      => 'Construindo experiências web modernas, rápidas e escaláveis.',
        'subheadline'   => 'Transformo ideias em sistemas robustos com PHP 8.5, CodeIgniter 4, JavaScript moderno e interfaces com foco em performance e experiência do usuário.',
        'availability'  => 'Disponível para projetos & oportunidades',
        'location'      => 'Brasil',
        'email'         => 'felipekaiobarr@gmail.com',
        'whatsapp'      => '', // Ex.: '5511999999999' (apenas números com DDI + DDD)
        'github'        => 'https://github.com/felipe-kaio',
        'linkedin'      => 'https://linkedin.com/in/felipe-kaio',
        'instagram'     => '',
        'heroImage'     => 'assets/img/hero-character.jpg',
        'cvPdfPath'     => 'assets/cv/Felipe-Kaio-Curriculo.pdf', // Coloque seu PDF aqui se quiser download direto
        'aboutLead'     => 'Sou apaixonado por arquitetura limpa, boas práticas e interfaces que dão prazer de usar.',
        'aboutBody'     => [
            'Atuo no desenvolvimento de aplicações web ponta a ponta — da modelagem de banco de dados e APIs REST seguras até interfaces responsivas, interativas e cheias de vida.',
            'Meu foco é unir engenharia sólida no back-end (PHP 8.5, CodeIgniter 4, SQL) com design cuidadoso e micro-interações no front-end, entregando produtos prontos para escalar em produção.',
        ],
    ];

    /**
     * Métricas exibidas na seção Sobre com animação de contagem.
     *
     * @var list<array{value: int, suffix: string, label: string}>
     */
    public array $stats = [
        ['value' => 15, 'suffix' => '+', 'label' => 'Projetos desenvolvidos'],
        ['value' => 10, 'suffix' => '+', 'label' => 'Tecnologias dominadas'],
        ['value' => 100, 'suffix' => '%', 'label' => 'Foco em código limpo'],
        ['value' => 24, 'suffix' => '/7', 'label' => 'Evolução contínua'],
    ];

    /**
     * Linha do tempo de experiência e formação.
     *
     * @var list<array{period: string, type: string, title: string, org: string, description: string, tags: list<string>}>
     */
    public array $timeline = [
        [
            'period'      => '2025 — Atual',
            'type'        => 'Experiência',
            'title'       => 'Desenvolvedor Full-Stack Web',
            'org'         => 'Projetos Autorais & Freelance',
            'description' => 'Desenvolvimento de plataformas web completas com PHP 8+, CodeIgniter 4, MySQL/MariaDB, APIs REST, painéis administrativos e interfaces modernas responsivas.',
            'tags'        => ['PHP 8.5', 'CodeIgniter 4', 'MySQL', 'JavaScript'],
        ],
        [
            'period'      => '2024 — 2025',
            'type'        => 'Formação',
            'title'       => 'Graduação & Especialização em Tecnologia',
            'org'         => 'Ensino Superior em TI',
            'description' => 'Aprofundamento em engenharia de software, estruturas de dados, banco de dados relacional, redes, segurança web e arquitetura MVC.',
            'tags'        => ['Arquitetura MVC', 'SQL', 'Redes', 'Git'],
        ],
        [
            'period'      => '2023 — 2024',
            'type'        => 'Base Técnica',
            'title'       => 'Fundamentos Web & Front-End Moderno',
            'org'         => 'Estudos & Laboratórios Práticos',
            'description' => 'Construção de landing pages de alta conversão, sistemas financeiros pessoais, integração com APIs externas e domínio de HTML5 semântico, CSS3 avançado e JavaScript ES6+.',
            'tags'        => ['HTML5', 'CSS3', 'JavaScript', 'UI/UX'],
        ],
    ];

    /**
     * Stack de tecnologias agrupada por categoria.
     *
     * @var list<array{id: string, title: string, subtitle: string, icon: string, items: list<array{name: string, level: int, note: string}>}>
     */
    public array $skillGroups = [
        [
            'id'       => 'backend',
            'title'    => 'Back-End & Arquitetura',
            'subtitle' => 'APIs seguras, regra de negócio e alta performance',
            'icon'     => 'server',
            'items'    => [
                ['name' => 'PHP 8.5', 'level' => 92, 'note' => 'Tipagem estrita, OOP, boas práticas'],
                ['name' => 'CodeIgniter 4', 'level' => 90, 'note' => 'MVC, Migrations, Filters, REST'],
                ['name' => 'Composer & PSR-4', 'level' => 88, 'note' => 'Autoloading e dependências'],
                ['name' => 'APIs REST & JSON', 'level' => 86, 'note' => 'Autenticação, validação e versionamento'],
            ],
        ],
        [
            'id'       => 'frontend',
            'title'    => 'Front-End & Interação',
            'subtitle' => 'Design responsivo, micro-interações e acessibilidade',
            'icon'     => 'layout',
            'items'    => [
                ['name' => 'HTML5 & Semântica', 'level' => 95, 'note' => 'SEO técnico e acessibilidade'],
                ['name' => 'CSS3 Moderno', 'level' => 92, 'note' => 'Grid, Flexbox, Custom Properties, Animações'],
                ['name' => 'JavaScript (ES6+)', 'level' => 88, 'note' => 'DOM, Fetch API, Scroll Choreography'],
                ['name' => 'UI/UX & Responsividade', 'level' => 87, 'note' => 'Mobile-first e sistemas de design'],
            ],
        ],
        [
            'id'       => 'data-devops',
            'title'    => 'Banco de Dados & Ferramentas',
            'subtitle' => 'Persistência confiável, versionamento e testes',
            'icon'     => 'database',
            'items'    => [
                ['name' => 'MySQL / MariaDB', 'level' => 88, 'note' => 'Modelagem relacional, índices e consultas'],
                ['name' => 'Git & GitHub', 'level' => 90, 'note' => 'Fluxo de branches, commits semânticos'],
                ['name' => 'Apache / WampServer', 'level' => 86, 'note' => 'VirtualHosts, mod_rewrite, Xdebug'],
                ['name' => 'PHPUnit & Testes', 'level' => 82, 'note' => 'Testes unitários e de integração CI4'],
            ],
        ],
    ];

    /**
     * Faixa animada (marquee) de tecnologias.
     *
     * @var list<string>
     */
    public array $marqueeTechs = [
        'PHP 8.5',
        'CodeIgniter 4',
        'MySQL',
        'MariaDB',
        'JavaScript ES6+',
        'HTML5',
        'CSS3',
        'REST API',
        'Composer',
        'Git & GitHub',
        'PHPUnit',
        'Apache',
        'UI/UX Design',
        'Clean Code',
    ];

    /**
     * Projetos em destaque (exibidos na grade com filtro, modal e página de detalhes /projeto/{slug}).
     *
     * @var list<array<string, mixed>>
     */
    public array $projects = [
        [
            'slug'        => 'sistema-gestao-financeira',
            'title'       => 'FinFlow — Gestão Financeira Inteligente',
            'category'    => 'fullstack',
            'categoryLbl' => 'Full-Stack',
            'year'        => '2026',
            'accent'      => 'teal',
            'image'       => 'assets/img/system-finflow.jpg',
            'summary'     => 'Aplicação web completa para controle de receitas, despesas, metas mensais e dashboards interativos com relatórios em tempo real.',
            'description' => 'O FinFlow nasceu para simplificar o controle financeiro pessoal e de pequenos negócios. Construído sobre CodeIgniter 4 e MySQL, traz autenticação segura, categorização automática de lançamentos, gráficos dinâmicos de fluxo de caixa e exportação de relatórios.',
            'tech'        => ['PHP 8.5', 'CodeIgniter 4', 'MySQL', 'JavaScript', 'CSS3'],
            'highlights'  => [
                'Dashboard em tempo real com balanço mensal e comparativo por categoria',
                'Autenticação protegida com hash seguro, CSRF e filtros por sessão',
                'Arquitetura MVC modular pronta para expansão multi-usuário',
                'Interface 100% responsiva com alternância de tema claro/escuro',
            ],
            'metrics'     => [
                ['label' => 'Tempo de resposta', 'value' => '< 60ms'],
                ['label' => 'Cobertura MVC', 'value' => 'Modular'],
                ['label' => 'Responsividade', 'value' => '100%'],
            ],
            'github'      => 'https://github.com/felipe-kaio',
            'demo'        => '',
            'featured'    => true,
        ],
        [
            'slug'        => 'api-pagamentos-webhooks',
            'title'       => 'PayCore — API de Pagamentos & Webhooks',
            'category'    => 'backend',
            'categoryLbl' => 'Back-End / API',
            'year'        => '2026',
            'accent'      => 'cyan',
            'image'       => 'assets/img/system-paycore.jpg',
            'summary'     => 'API RESTful robusta para geração de cobranças, conciliação de status via webhooks assinados e logs auditáveis.',
            'description' => 'Serviço back-end estruturado para integrar gateways de pagamento com confiabilidade. Implementa validação rigorosa de payloads, idempotência para evitar cobranças duplicadas, fila de reprocessamento de webhooks e suíte de testes automatizados com PHPUnit.',
            'tech'        => ['PHP 8.5', 'CodeIgniter 4', 'REST API', 'PHPUnit', 'MySQL'],
            'highlights'  => [
                'Verificação de assinatura HMAC em webhooks recebidos',
                'Chaves de idempotência para garantir transações seguras',
                'Documentação clara de endpoints, códigos HTTP e exemplos JSON',
                'Testes automatizados cobrindo fluxos felizes e cenários de erro',
            ],
            'metrics'     => [
                ['label' => 'Segurança', 'value' => 'HMAC + CSRF'],
                ['label' => 'Formato', 'value' => 'REST JSON'],
                ['label' => 'Testes', 'value' => 'PHPUnit'],
            ],
            'github'      => 'https://github.com/felipe-kaio',
            'demo'        => '',
            'featured'    => true,
        ],
        [
            'slug'        => 'portal-streaming-catalogo',
            'title'       => 'CinePulse — Catálogo Interativo & Streaming UI',
            'category'    => 'frontend',
            'categoryLbl' => 'Front-End',
            'year'        => '2025',
            'accent'      => 'sky',
            'image'       => 'assets/img/system-cinepulse.jpg',
            'summary'     => 'Interface cinematográfica de alta fluidez com busca instantânea, filtros por gênero, listas personalizadas e animações suaves.',
            'description' => 'Projeto focado em experiência visual e performance no navegador. Explora animações guiadas por scroll, carregamento assíncrono de cards, sistema de favoritos persistente no cliente e navegação totalmente acessível por teclado.',
            'tech'        => ['JavaScript ES6+', 'HTML5', 'CSS3', 'Fetch API', 'UI/UX'],
            'highlights'  => [
                'Busca instantânea com debounce e filtragem combinada por múltiplos critérios',
                'Micro-interações fluidas a 60fps respeitando prefers-reduced-motion',
                'Layout adaptativo pensado para desktop, tablet e mobile',
                'Zero frameworks pesados — código limpo e carregamento ultrarrápido',
            ],
            'metrics'     => [
                ['label' => 'Performance', 'value' => '60 FPS'],
                ['label' => 'Dependências', 'value' => 'Zero bloat'],
                ['label' => 'Acessibilidade', 'value' => 'Semântica'],
            ],
            'github'      => 'https://github.com/felipe-kaio',
            'demo'        => '',
            'featured'    => true,
        ],
        [
            'slug'        => 'cms-portfolio-codeigniter',
            'title'       => 'FK.dev — Portfólio Modular em CodeIgniter 4',
            'category'    => 'fullstack',
            'categoryLbl' => 'Full-Stack',
            'year'        => '2026',
            'accent'      => 'emerald',
            'image'       => '',
            'summary'     => 'Este próprio portfólio: arquitetura limpa em CodeIgniter 4.7 com PHP 8.5, animações guiadas por scroll e formulário de contato validado.',
            'description' => 'Projetado para servir tanto como vitrine profissional quanto como demonstração prática de organização de código. Conta com views modulares, fonte única de dados, validação server-side com proteção CSRF/honeypot, tema Dark/Light e currículo imprimível em PDF.',
            'tech'        => ['PHP 8.5', 'CodeIgniter 4.7', 'CSS3', 'JavaScript', 'PHPUnit'],
            'highlights'  => [
                'Coreografia de scroll em tempo real com barra de progresso e iluminação dinâmica',
                'Endpoints reais em CodeIgniter 4 para detalhes de projeto, currículo e contato',
                'Proteção nativa contra CSRF e bots (honeypot) no envio de mensagens',
                'Testes automatizados de rotas e validação incluídos no repositório',
            ],
            'metrics'     => [
                ['label' => 'Runtime', 'value' => 'PHP 8.5'],
                ['label' => 'Framework', 'value' => 'CI 4.7.7'],
                ['label' => 'Temas', 'value' => 'Dark / Light'],
            ],
            'github'      => 'https://github.com/felipe-kaio',
            'demo'        => '',
            'featured'    => false,
        ],
    ];

    /**
     * Busca um projeto pelo slug.
     *
     * @return array<string, mixed>|null
     */
    public function findProjectBySlug(string $slug): ?array
    {
        foreach ($this->projects as $project) {
            if ($project['slug'] === $slug) {
                return $project;
            }
        }

        return null;
    }
}
