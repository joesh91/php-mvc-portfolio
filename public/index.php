<?php

declare(strict_types=1);

use App\Controllers\HomeController;
use App\Controllers\AboutController;
use App\Controllers\SkillsController;
use App\Controllers\ProjectsController;
use App\Controllers\ContactController;
use App\Controllers\AuthController;
use App\Controllers\AdminController;
use App\Controllers\AdminProjectsController;
use App\Controllers\AdminMessagesController;

use App\Core\Router;
use App\Core\Database;

use App\Models\Project;
use App\Models\Admin;
use App\Models\ContactMessage;


// Project root directory.
define('BASE_PATH', dirname(__DIR__));

/*
|--------------------------------------------------------------------------
| Secure Session Configuration
|--------------------------------------------------------------------------
*/

if (session_status() === PHP_SESSION_NONE) {

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');

    session_set_cookie_params([
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS'])
            && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax',
        'path' => '/',
    ]);

    session_start();
}

/*
|--------------------------------------------------------------------------
| Autoloading
|--------------------------------------------------------------------------
*/

spl_autoload_register(function (string $class): void {

    $prefix = 'App\\';
    $baseDirectory = BASE_PATH . '/app/';

    // Ignore classes outside the App namespace.
    if (strncmp($prefix, $class, strlen($prefix)) !== 0) {
        return;
    }

    // Remove namespace prefix.
    $relativeClass = substr($class, strlen($prefix));

    // Convert namespace separators into directory separators.
    $file = $baseDirectory
        . str_replace('\\', '/', $relativeClass)
        . '.php';

    // Load class if the file exists.
    if (is_file($file)) {
        require_once $file;
    }
});

/*
|--------------------------------------------------------------------------
| Load Configuration
|--------------------------------------------------------------------------
*/

$config = require BASE_PATH . '/config/config.php';

/*
|--------------------------------------------------------------------------
| Initialize Router and Database
|--------------------------------------------------------------------------
*/

$router = new Router();

$database = new Database($config['database']);
$pdo = $database->getConnection();

/*
|--------------------------------------------------------------------------
| Initialize Models
|--------------------------------------------------------------------------
*/

$projectModel = new Project($pdo);
$contactModel = new ContactMessage($pdo);
$adminModel = new Admin($pdo);

/*
|--------------------------------------------------------------------------
| Initialize Controllers
|--------------------------------------------------------------------------
*/

$homeController = new HomeController($projectModel);

$aboutController = new AboutController();

$skillsController = new SkillsController();

$projectsController = new ProjectsController($projectModel);

$contactController = new ContactController($contactModel);

$adminController = new AdminController($contactModel);

$authController = new AuthController($adminModel);

$adminProjectsController = new AdminProjectsController($projectModel);

$adminMessagesController = new AdminMessagesController($contactModel);

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

$router->get('/', [$homeController, 'index']);

$router->get('/about', [$aboutController, 'index']);

$router->get('/skills', [$skillsController, 'index']);

$router->get('/projects', [$projectsController, 'index']);

$router->get('/contact', [$contactController, 'index']);
$router->post('/contact', [$contactController, 'store']);

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

$router->get('/admin/login', [$authController, 'login']);
$router->post('/admin/login', [$authController, 'login']);

$router->post('/admin/logout', [$authController, 'logout']);

/*
|--------------------------------------------------------------------------
| Admin Dashboard Routes
|--------------------------------------------------------------------------
*/

$router->get('/admin', [$adminController, 'index']);

/*
|--------------------------------------------------------------------------
| Admin Project Routes
|--------------------------------------------------------------------------
*/

$router->get('/admin/projects', [$adminProjectsController, 'index']);

$router->get('/admin/projects/create', [$adminProjectsController, 'create']);

$router->post('/admin/projects/store', [$adminProjectsController, 'store']);

$router->get('/admin/projects/edit', [$adminProjectsController, 'edit']);

$router->post('/admin/projects/update', [$adminProjectsController, 'update']);

$router->post('/admin/projects/delete', [$adminProjectsController, 'delete']);

/*
|--------------------------------------------------------------------------
| Admin Message Routes
|--------------------------------------------------------------------------
*/

$router->get('/admin/messages', [$adminMessagesController, 'index']);

$router->get('/admin/messages/view', [$adminMessagesController, 'view']);

$router->post('/admin/messages/toggle-status', [$adminMessagesController, 'toggleReadStatus']);

$router->post('/admin/messages/delete', [$adminMessagesController, 'delete']);

/*
|--------------------------------------------------------------------------
| Dispatch Request
|--------------------------------------------------------------------------
*/

$router->dispatch();
