<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;
use Config\PortfolioData;

class Home extends BaseController
{
    private PortfolioData $portfolio;

    public function __construct()
    {
        $this->portfolio = config(PortfolioData::class);
    }

    public function index(): string
    {
        $categories = [
            'all'       => 'Todos',
            'fullstack' => 'Full-Stack',
            'backend'   => 'QA & Back-End',
            'frontend'  => 'Front-End & CI4',
        ];

        return view('portfolio/home', [
            'pageTitle'    => $this->portfolio->profile['name'] . ' — ' . $this->portfolio->profile['role'],
            'pageDesc'     => $this->portfolio->profile['subheadline'],
            'profile'      => $this->portfolio->profile,
            'education'    => $this->portfolio->education,
            'stats'        => $this->portfolio->stats,
            'timeline'     => $this->portfolio->timeline,
            'skillGroups'  => $this->portfolio->skillGroups,
            'softSkills'   => $this->portfolio->softSkills,
            'marqueeTechs' => $this->portfolio->marqueeTechs,
            'projects'     => $this->portfolio->projects,
            'categories'   => $categories,
        ]);
    }

    public function project(string $slug): string
    {
        $project = $this->portfolio->findProjectBySlug($slug);

        if ($project === null) {
            throw PageNotFoundException::forPageNotFound('Projeto não encontrado.');
        }

        $related = array_values(array_filter(
            $this->portfolio->projects,
            static fn (array $item): bool => $item['slug'] !== $slug
        ));

        return view('portfolio/project_detail', [
            'pageTitle' => $project['title'] . ' — ' . $this->portfolio->profile['brand'],
            'pageDesc'  => $project['summary'],
            'profile'   => $this->portfolio->profile,
            'project'   => $project,
            'related'   => array_slice($related, 0, 2),
        ]);
    }

    public function resume(): ResponseInterface|string
    {
        $pdfRelative = $this->portfolio->profile['cvPdfPath'] ?? '';
        $pdfAbsolute = FCPATH . ltrim($pdfRelative, '/\\');

        if ($pdfRelative !== '' && is_file($pdfAbsolute)) {
            return $this->response->download($pdfAbsolute, null);
        }

        return view('portfolio/resume', [
            'pageTitle'   => 'Currículo — ' . $this->portfolio->profile['fullName'],
            'pageDesc'    => 'Currículo profissional de ' . $this->portfolio->profile['fullName'],
            'profile'     => $this->portfolio->profile,
            'education'   => $this->portfolio->education,
            'timeline'    => $this->portfolio->timeline,
            'skillGroups' => $this->portfolio->skillGroups,
            'softSkills'  => $this->portfolio->softSkills,
            'projects'    => $this->portfolio->projects,
        ]);
    }
}
