<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Fonte única de dados do portfólio de Felipe Kaio Barros Forte.
 * Edite aqui para atualizar automaticamente todo o site e o currículo em /curriculo.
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
        'fullName'      => 'Felipe Kaio Barros Forte',
        'brand'         => 'FK developer',
        'initials'      => 'FK',
        'role'          => 'Desenvolvedor Full-Stack',
        'headline'      => 'Sistemas web modernos, gestão inteligente e engenharia de software na prática.',
        'subheadline'   => 'Desenvolvedor Full-Stack atuando na Prefeitura de São Gonçalo do Amarante, graduando em Engenharia de Software (UniAteneu) e Técnico em Informática — unindo PHP, CodeIgniter 4, Laravel, SQL, QA e agentes de IA.',
        'availability'  => 'Desenvolvedor Full-Stack • São Gonçalo do Amarante - CE',
        'location'      => 'São Gonçalo do Amarante - CE',
        'address'       => 'São Gonçalo do Amarante - CE',
        'phone'         => '(85) 99259-1642',
        'whatsapp'      => '5585992591642',
        'email'         => 'felipekaiobarr@gmail.com',
        'github'        => 'https://github.com/Felipe-Kaio',
        'githubHandle'  => 'github.com/Felipe-Kaio',
        'heroImage'     => 'assets/img/hero-character.jpg',
        'realPhoto'     => 'assets/img/felipe-real.jpg',
        'cutoutPhoto'   => 'assets/img/felipe-cutout.png',
        'cvPdfPath'     => 'assets/cv/Felipe-Kaio-Curriculo.pdf', // Opcional: salve um PDF pronto aqui para download direto
        'objective'     => 'Estudante de Engenharia de Software com formação técnica em Informática e experiência prática em sistemas corporativos e públicos. Busco aplicar conhecimentos de engenharia, análise de requisitos, QA e desenvolvimento full-stack para entregar soluções reais de alto impacto.',
        'aboutLead'     => 'Técnico em Informática, estudante de Engenharia de Software e Desenvolvedor Full-Stack focado em sistemas de gestão, qualidade de software e inovação com IA.',
        'aboutBody'     => [
            'Atualmente atuo como Desenvolvedor Full-Stack na Prefeitura de São Gonçalo do Amarante, operando e construindo novas soluções tecnológicas para o município com foco em gestão de pessoas e gestão financeira, aplicando análise de requisitos e controle de qualidade de sistemas.',
            'Passei pela área de QA e desenvolvimento no sistema SIGO (Sistema Integrado de Gerenciamento Orçamentário) e idealizei o Projeto Salida para automação da liberação escolar. Trabalho com PHP (CodeIgniter 4 e Laravel), JavaScript, MySQL, PostgreSQL, Git/GitHub e manipulação de LLMs e agentes de IA.',
        ],
    ];

    /**
     * Formação acadêmica (exibida no perfil e no currículo).
     *
     * @var list<array{degree: string, level: string, institution: string, period: string, status: string}>
     */
    public array $education = [
        [
            'degree'      => 'Engenharia de Software',
            'level'       => 'Bacharelado',
            'institution' => 'UniAteneu',
            'period'      => '2026 — 2030',
            'status'      => 'Cursando',
        ],
        [
            'degree'      => 'Técnico em Informática',
            'level'       => 'Técnico',
            'institution' => 'EEEP Walter Ramos de Araújo',
            'period'      => '2023 — 2025',
            'status'      => 'Concluído',
        ],
    ];

    /**
     * Métricas exibidas na seção Sobre com animação de contagem.
     *
     * @var list<array{value: int, suffix: string, label: string}>
     */
    public array $stats = [
        ['value' => 3, 'suffix' => '+', 'label' => 'Anos em tecnologia e código'],
        ['value' => 2, 'suffix' => '', 'label' => 'Bancos SQL (MySQL & PostgreSQL)'],
        ['value' => 2, 'suffix' => '', 'label' => 'Frameworks PHP (CI4 & Laravel)'],
        ['value' => 100, 'suffix' => '%', 'label' => 'Foco em QA & código limpo'],
    ];

    /**
     * Linha do tempo de experiência profissional e formação.
     *
     * @var list<array{period: string, type: string, title: string, org: string, description: string, tags: list<string>}>
     */
    public array $timeline = [
        [
            'period'      => 'Atualmente',
            'type'        => 'Experiência',
            'title'       => 'Desenvolvedor Full-Stack',
            'org'         => 'Prefeitura de São Gonçalo do Amarante',
            'description' => 'Atuação no desenvolvimento full-stack, operando e criando novas soluções tecnológicas para o município com foco em gestão de pessoas e gestão financeira, colocando em prática análise de requisitos e controle de qualidade de sistemas.',
            'tags'        => ['PHP', 'CodeIgniter 4', 'Laravel', 'SQL', 'QA'],
        ],
        [
            'period'      => '2025 — 2026',
            'type'        => 'Estágio em TI',
            'title'       => 'Estagiário de TI — QA & Desenvolvimento (SIGO)',
            'org'         => 'Prefeitura de São Gonçalo do Amarante',
            'description' => 'Atuação durante o ciclo de desenvolvimento do SIGO (Sistema Integrado de Gerenciamento Orçamentário), exercendo a função de QA durante todo o projeto com participações práticas na parte de desenvolvimento.',
            'tags'        => ['SIGO', 'Quality Assurance', 'Análise de Sistemas', 'Desenvolvimento'],
        ],
        [
            'period'      => '2024 — 2025',
            'type'        => 'Projeto Real',
            'title'       => 'Criador & Desenvolvedor — Projeto Salida',
            'org'         => 'EEEP Walter Ramos de Araújo',
            'description' => 'Desenvolvimento de sistema escolar para controle de entradas e saídas de alunos e comunicação direta com responsáveis, incluindo base de relatórios e registro em banco de dados para acompanhamento da gestão administrativa.',
            'tags'        => ['PHP', 'JavaScript', 'MySQL', 'Relatórios'],
        ],
        [
            'period'      => '2026 — 2030',
            'type'        => 'Graduação',
            'title'       => 'Bacharelado em Engenharia de Software (Cursando)',
            'org'         => 'UniAteneu',
            'description' => 'Formação superior voltada para engenharia de software, arquitetura de sistemas, bancos de dados, metodologias ágeis e qualidade de software.',
            'tags'        => ['Engenharia de Software', 'Arquitetura', 'Metodologias Ágeis'],
        ],
        [
            'period'      => '2023 — 2025',
            'type'        => 'Formação Técnica',
            'title'       => 'Técnico em Informática (Concluído)',
            'org'         => 'EEEP Walter Ramos de Araújo',
            'description' => 'Base sólida em programação web, lógica, redes, bancos de dados relacionais e desenvolvimento de sistemas completos.',
            'tags'        => ['Informática', 'Desenvolvimento Web', 'Banco de Dados'],
        ],
    ];

    /**
     * Stack técnica agrupada por categoria (baseada diretamente no currículo).
     *
     * @var list<array{id: string, title: string, subtitle: string, icon: string, items: list<array{name: string, level: int, note: string}>}>
     */
    public array $skillGroups = [
        [
            'id'       => 'backend',
            'title'    => 'Back-End & Frameworks',
            'subtitle' => 'PHP moderno, arquitetura MVC e sistemas de gestão',
            'icon'     => 'server',
            'items'    => [
                ['name' => 'PHP & JavaScript', 'level' => 92, 'note' => 'Desenvolvimento full-stack de sistemas web'],
                ['name' => 'CodeIgniter 4 (CI4)', 'level' => 90, 'note' => 'MVC, rotas, filtros, segurança e APIs'],
                ['name' => 'Laravel', 'level' => 86, 'note' => 'Ecossistema moderno, Eloquent e Blade'],
                ['name' => 'Análise & Requisitos', 'level' => 88, 'note' => 'Levantamento de requisitos e regras de negócio'],
            ],
        ],
        [
            'id'       => 'data-qa',
            'title'    => 'Dados, Versionamento & QA',
            'subtitle' => 'Persistência relacional, testes e entrega confiável',
            'icon'     => 'database',
            'items'    => [
                ['name' => 'MySQL & PostgreSQL', 'level' => 88, 'note' => 'Modelagem relacional, consultas e relatórios'],
                ['name' => 'Git & GitHub', 'level' => 90, 'note' => 'Versionamento, branches e colaboração em equipe'],
                ['name' => 'Controle de Qualidade (QA)', 'level' => 89, 'note' => 'Validação de fluxos críticos e prevenção de bugs'],
                ['name' => 'Metodologias Ágeis', 'level' => 86, 'note' => 'Organização de entregas e evolução contínua'],
            ],
        ],
        [
            'id'       => 'ai-frontend',
            'title'    => 'IA Aplicada & Front-End',
            'subtitle' => 'Produtividade com agentes de IA e UX focada no usuário',
            'icon'     => 'layout',
            'items'    => [
                ['name' => 'Manipulação de LLMs', 'level' => 90, 'note' => 'Engenharia de prompts e fluxos assistidos por IA'],
                ['name' => 'Agentes de IA no Dev', 'level' => 88, 'note' => 'Desenvolvimento acelerado com agentes autônomos'],
                ['name' => 'HTML5 & CSS3', 'level' => 90, 'note' => 'Interfaces limpas, responsivas e performáticas'],
                ['name' => 'UX & Acessibilidade', 'level' => 85, 'note' => 'Fluxos claros para gestores e usuários finais'],
            ],
        ],
    ];

    /**
     * Habilidades profissionais / comportamentais (Soft Skills do currículo).
     *
     * @var list<string>
     */
    public array $softSkills = [
        'Ótima comunicação',
        'Bom trabalho em equipe',
        'Bom trabalho sob pressão',
        'Metodologias Ágeis',
        'Fácil aprendizado de novas tecnologias',
        'Experiência em desenvolvimento com agentes de IA',
    ];

    /**
     * Faixa contínua de tecnologias.
     *
     * @var list<string>
     */
    public array $marqueeTechs = [
        'PHP 8.5',
        'CodeIgniter 4',
        'Laravel',
        'JavaScript',
        'MySQL',
        'PostgreSQL',
        'Git & GitHub',
        'Manipulação de LLMs',
        'Agentes de IA',
        'Análise de Requisitos',
        'QA & Qualidade',
        'Metodologias Ágeis',
    ];

    /**
     * Principais sistemas reais do portfólio.
     *
     * @var list<array<string, mixed>>
     */
    public array $projects = [
        [
            'slug'        => 'usetrechos-ecommerce-editorial',
            'title'       => 'Usetrechos — E-commerce Streetwear Rústico & Elegante',
            'category'    => 'fullstack',
            'categoryLbl' => 'Full-Stack & UI',
            'year'        => '2026',
            'accent'      => 'blue',
            'image'       => 'assets/img/usetrechos-cover.jpg',
            'gallery'     => [
                ['src' => 'assets/img/usetrechos-vista.jpg', 'alt' => 'Usetrechos — Vista Autenticidade'],
                ['src' => 'assets/img/usetrechos-copa.jpg', 'alt' => 'Usetrechos — Coleção Copa'],
                ['src' => 'assets/img/usetrechos-postura.jpg', 'alt' => 'Usetrechos — Simplicidade com Postura'],
                ['src' => 'assets/img/usetrechos-casual.jpg', 'alt' => 'Usetrechos — Casual e Elegante'],
            ],
            'summary'     => 'Loja virtual de moda streetwear desenvolvida em CodeIgniter 4 com estética editorial rústica e elegante, catálogo dinâmico, página de produto, carrinho em sessão e layout 100% responsivo.',
            'description' => 'O Usetrechos é um e-commerce completo de moda urbana construído em PHP com CodeIgniter 4. O projeto une arquitetura MVC limpa no back-end — com listagem de destaques, catálogo de produtos, detalhes individuais e gerenciamento completo de carrinho em sessão (adicionar, aumentar, diminuir, remover e checkout) — a um front-end editorial inspirado em lookbooks contemporâneos, com paleta em tons de linho/pedra, carvão e bronze, tipografia mista (Syne, Cormorant Garamond e DM Sans) e responsividade para desktop, tablet e mobile.',
            'tech'        => ['PHP', 'CodeIgniter 4', 'MySQL', 'CSS3 Editorial', 'Bootstrap 5', 'JavaScript'],
            'highlights'  => [
                'Design editorial rústico e elegante com lookbook integrado às fotos reais da marca',
                'Arquitetura MVC em CodeIgniter 4 com rotas nomeadas, models e views modulares',
                'Carrinho de compras completo em sessão com controle de quantidade e cálculo de subtotal',
                'Interface totalmente responsiva adaptada para desktop, tablet e smartphones',
            ],
            'metrics'     => [
                ['label' => 'Framework', 'value' => 'CI 4'],
                ['label' => 'Design', 'value' => 'Editorial'],
                ['label' => 'Plataformas', 'value' => '100% Resp.'],
            ],
            'github'      => 'https://github.com/Felipe-Kaio',
            'demo'        => '',
            'featured'    => true,
        ],
        [
            'slug'        => 'granalab-gestao-financeira',
            'title'       => 'GranaLab — Organização Financeira & Projeções',
            'category'    => 'fullstack',
            'categoryLbl' => 'Full-Stack & FinTech UI',
            'year'        => '2026',
            'accent'      => 'green',
            'image'       => 'assets/img/system-granalab.jpg',
            'gallery'     => [],
            'summary'     => 'Sistema web completo de organização financeira pessoal em CodeIgniter 4 e MySQL, com Dashboard Bento Grid, Planilha Mensal inline, motor de parcelamentos, simulador futuro e exportação Excel (.xlsx) anual em blocos.',
            'description' => 'O GranaLab é uma aplicação full-stack desenvolvida em PHP 8.2+ com CodeIgniter 4 e MySQL, projetada com visual Bento Grid de alto contraste (Dark Hero + Light Workspace). Possui controle mensal e anual com comparativo YoY, motor inteligente de parcelamentos com quitação antecipada, simulador de impacto de novas compras nos próximos 12 meses, planilha mensal rápida com edição inline e exportação profissional em Excel (.xlsx) via PhpSpreadsheet com todos os meses do ano organizados em blocos.',
            'tech'        => ['PHP 8.2+', 'CodeIgniter 4', 'MySQL', 'JavaScript ES6+', 'Chart.js', 'PhpSpreadsheet'],
            'highlights'  => [
                'Arquitetura MVC + Services (FinanceiroService e ExcelExportService) com CSRF e AuthFilter',
                'Dashboard interativo com gráficos dinâmicos (Fluxo de Caixa, Categorias e Projeção 12 meses)',
                'Planilha Mensal rápida com adição e edição inline de gastos, parcelas e ganhos extras',
                'Exportação em Excel (.xlsx) com 12 blocos mensais organizados em grade 3×4 para armazenamento',
            ],
            'metrics'     => [
                ['label' => 'Arquitetura', 'value' => 'CI4 + Services'],
                ['label' => 'Exportação', 'value' => 'XLSX 3×4'],
                ['label' => 'Gráficos', 'value' => 'Chart.js'],
            ],
            'github'      => 'https://github.com/Felipe-Kaio/granalab',
            'demo'        => '',
            'featured'    => true,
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
