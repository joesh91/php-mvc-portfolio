<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

class AboutController extends Controller
{
    /**
     * Display the About Me page.
     */
    public function index(): void
    {
        $this->render('about/index', [
            'title' => 'About Me | My Portfolio',
        ]);
    }
}