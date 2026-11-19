<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;
use Throwable;

abstract class Controller
{
    /**
     * Render a view inside the shared main layout.
     *
     * @param string $view View path relative to the Views directory.
     * @param array $data Data passed from the controller to the view.
     */
    protected function render(string $view, array $data = []): void
    {
        $viewsDirectory = dirname(__DIR__) . '/Views/';

        // Validate the requested view path.
        if (
            $view === '' ||
            str_contains($view, '..') ||
            !preg_match('/^[a-zA-Z0-9_\/-]+$/', $view)
        ) {
            throw new RuntimeException('Invalid view path.');
        }

        $viewPath = $viewsDirectory . $view . '.php';
        $layoutPath = $viewsDirectory . 'layouts/main.php';

        if (!is_file($viewPath)) {
            throw new RuntimeException('Requested view could not be found.');
        }

        if (!is_file($layoutPath)) {
            throw new RuntimeException('Main layout could not be found.');
        }

        // Prepare the page title.
        $pageTitle = $data['title'] ?? 'My Portfolio';

        if (!is_string($pageTitle)) {
            $pageTitle = 'My Portfolio';
        }

        // Make supplied data available inside the view.
        extract($data, EXTR_SKIP);

        // Capture the individual view's HTML.
        ob_start();

        try {

            require $viewPath;

            $content = ob_get_clean();

        } catch (Throwable $exception) {

            ob_end_clean();

            throw $exception;
        }

        // Render the captured content inside the main layout.
        require $layoutPath;
    }
}
