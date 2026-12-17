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
            'slug'        => 'projeto-salida',
            'title'       => 'Projeto Salida — Controle de Liberação Escolar',
            'category'    => 'fullstack',
            'categoryLbl' => 'Full-Stack',
            'year'        => '2024 — 2025',
            'accent'      => 'blue',
            'image'       => 'assets/img/system-cinepulse.jpg',
            'summary'     => 'Sistema institucional de controle de entradas e saídas de alunos e comunicação direta entre responsáveis e gestão escolar, com base completa de relatórios.',
            'description' => 'Desenvolvido na EEEP Walter Ramos de Araújo, o Projeto Salida resolve o gargalo da liberação de estudantes: responsáveis solicitam a saída dos filhos diretamente pelo sistema, sem precisar ligar ou se deslocar até a escola. A gestão administrativa analisa e responde à solicitação em tempo real, mantendo todos os registros armazenados em banco de dados e relatórios gerenciais para controle seguro de quem foi liberado.',
            'tech'        => ['PHP', 'JavaScript', 'MySQL', 'HTML5', 'CSS3'],
            'highlights'  => [
                'Solicitação remota de saída pelos responsáveis sem ligações ou deslocamento presencial',
                'Fluxo administrativo de aprovação e resposta em tempo real pela gestão da escola',
                'Histórico completo em banco de dados com status de cada liberação de aluno',
                'Base de relatórios para auditoria e controle diário de entradas e saídas',
            ],
            'metrics'     => [
                ['label' => 'Instituição', 'value' => 'EEEP WRA'],
                ['label' => 'Persistência', 'value' => 'Banco SQL'],
                ['label' => 'Relatórios', 'value' => 'Integrados'],
            ],
            'github'      => 'https://github.com/Felipe-Kaio',
            'demo'        => '',
            'featured'    => true,
        ],
        [
            'slug'        => 'sigo-gerenciamento-orcamentario',
            'title'       => 'SIGO — Sistema Integrado de Gerenciamento Orçamentário',
            'category'    => 'backend',
            'categoryLbl' => 'QA & Back-End',
            'year'        => '2025 — 2026',
            'accent'      => 'blue',
            'image'       => 'assets/img/system-finflow.jpg',
            'summary'     => 'Sistema público de gerenciamento orçamentário da Prefeitura de São Gonçalo do Amarante, com atuação completa em QA e apoio no desenvolvimento.',
            'description' => 'Durante o estágio em TI na Prefeitura de São Gonçalo do Amarante, atuei durante todo o ciclo de desenvolvimento do SIGO (Sistema Integrado de Gerenciamento Orçamentário). Conduzi a rotina de Quality Assurance (QA) — validando regras de negócio, fluxos orçamentários e integridade dos dados — além de contribuir diretamente em entregas de desenvolvimento.',
            'tech'        => ['QA / Testes', 'PHP', 'SQL', 'Análise de Requisitos', 'Git'],
            'highlights'  => [
                'Garantia de qualidade (QA) de ponta a ponta durante todo o ciclo do projeto',
                'Validação de regras de negócio críticas para controle orçamentário municipal',
                'Apoio técnico no desenvolvimento de funcionalidades e correção de inconsistências',
                'Trabalho colaborativo com equipe de TI em ambiente de gestão pública real',
            ],
            'metrics'     => [
                ['label' => 'Órgão', 'value' => 'Pref. SGA'],
                ['label' => 'Atuação', 'value' => 'QA + Dev'],
                ['label' => 'Domínio', 'value' => 'Orçamento'],
            ],
            'github'      => 'https://github.com/Felipe-Kaio',
            'demo'        => '',
            'featured'    => true,
        ],
        [
            'slug'        => 'sistemas-gestao-municipal-sga',
            'title'       => 'Soluções Municipais — Gestão de Pessoas & Finanças',
            'category'    => 'fullstack',
            'categoryLbl' => 'Full-Stack',
            'year'        => '2026 — Atual',
            'accent'      => 'blue',
            'image'       => 'assets/img/system-paycore.jpg',
            'summary'     => 'Desenvolvimento e operação de sistemas web voltados à gestão de pessoas e gestão financeira para o município de São Gonçalo do Amarante.',
            'description' => 'Atuação profissional como Desenvolvedor Full-Stack na Prefeitura de São Gonçalo do Amarante, criando e mantendo soluções tecnológicas internas focadas em gestão de pessoas e finanças. Combina levantamento de requisitos com os setores, arquitetura back-end em PHP (CodeIgniter 4 / Laravel), bancos MySQL/PostgreSQL e controle rigoroso de qualidade.',
            'tech'        => ['PHP', 'CodeIgniter 4', 'Laravel', 'PostgreSQL', 'MySQL', 'JavaScript'],
            'highlights'  => [
                'Sistemas voltados para eficiência operacional em gestão de pessoas e finanças públicas',
                'Levantamento de requisitos direto com usuários e tradução em módulos escaláveis',
                'Aplicação prática de QA, versionamento Git e metodologias ágeis no dia a dia',
                'Uso estratégico de LLMs e agentes de IA para acelerar entregas com qualidade',
            ],
            'metrics'     => [
                ['label' => 'Status', 'value' => 'Em produção'],
                ['label' => 'Foco', 'value' => 'RH & Finanças'],
                ['label' => 'Stack', 'value' => 'Full-Stack'],
            ],
            'github'      => 'https://github.com/Felipe-Kaio',
            'demo'        => '',
            'featured'    => true,
        ],
        [
            'slug'        => 'portifolio-fk-codeigniter',
            'title'       => 'FK developer — Portfólio Arquitetônico em CodeIgniter 4',
            'category'    => 'frontend',
            'categoryLbl' => 'Front-End & CI4',
            'year'        => '2026',
            'accent'      => 'blue',
            'image'       => '',
            'summary'     => 'Portfólio próprio construído em PHP 8.5 e CodeIgniter 4.7 com design sólido preto e azul, zero gradientes, alta performance em scroll e currículo em PDF.',
            'description' => 'Desenvolvido para ser tanto vitrine profissional quanto prova técnica de arquitetura limpa. Traz views modulares, fonte única de dados, rotas dedicadas para detalhes de sistemas e currículo imprimível, formulário de contato com validação server-side (CSRF + honeypot) e testes automatizados em PHPUnit.',
            'tech'        => ['PHP 8.5', 'CodeIgniter 4.7', 'JavaScript', 'CSS3', 'PHPUnit'],
            'highlights'  => [
                'Performance otimizada a 60fps com animações GPU e IntersectionObserver',
                'Identidade visual própria em preto e azul sólido (sem gradientes ou translucidez)',
                'Formulário de contato validado com proteção CSRF e honeypot anti-spam',
                'Suíte automatizada de testes de rotas e endpoints com PHPUnit',
            ],
            'metrics'     => [
                ['label' => 'Runtime', 'value' => 'PHP 8.5'],
                ['label' => 'Framework', 'value' => 'CI 4.7.7'],
                ['label' => 'Testes', 'value' => 'PHPUnit'],
            ],
            'github'      => 'https://github.com/Felipe-Kaio',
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
