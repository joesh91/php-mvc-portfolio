<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Project;

class ProjectsController extends Controller
{
    private Project $projectModel;

    public function __construct(Project $projectModel)
    {
        $this->projectModel = $projectModel;
    }

    /**
     * Display all portfolio projects.
     */
    public function index(): void
    {
        $projects = $this->projectModel->getAll();

        $this->render('projects/index', [
            'title' => 'My Projects | My Portfolio',
            'projects' => $projects,
        ]);
    }
}
