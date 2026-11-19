<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Project;

class HomeController extends Controller
{
    private Project $projectModel;

    public function __construct(Project $projectModel)
    {
        $this->projectModel = $projectModel;
    }

    /**
     * Display the homepage with featured projects.
     */
    public function index(): void
    {
        $projects = $this->projectModel->getFeatured();

        $this->render('home/index', [
            'title' => 'Home | My Portfolio',
            'projects' => $projects,
        ]);
    }
}
