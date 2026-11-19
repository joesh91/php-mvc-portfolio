<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

class SkillsController extends Controller
{
    /**
     * Display the Skills page.
     */
    public function index(): void
    {
        $this->render('skills/index', [
            'title' => 'My Skills | My Portfolio',
        ]);
    }
}