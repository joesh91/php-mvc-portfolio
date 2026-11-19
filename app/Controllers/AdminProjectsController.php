<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Csrf;
use App\Models\Project;
use PDOException;
use RuntimeException;

class AdminProjectsController extends Controller
{
    private Project $projectModel;

    public function __construct(Project $projectModel)
    {
        $this->projectModel = $projectModel;
    }

    public function index(): void
    {
        if (empty($_SESSION['admin_id'])) {
            header('Location: /admin/login');
            exit;
        }

        $projects = $this->projectModel->getAll();

        $this->render('admin/projects/index', [
            'title' => 'Manage Projects',
            'projects' => $projects,
            'csrfToken' => Csrf::token()
        ]);
    }

    public function create(): void
    {
        if (empty($_SESSION['admin_id'])) {
            header('Location: /admin/login');
            exit;
        }

        $this->render('admin/projects/create', [
            'title' => 'Create Project',
            'errors' => [],
            'old' => [],
            'csrfToken' => Csrf::token()
        ]);
    }

    public function store(): void
    {
        if (empty($_SESSION['admin_id'])) {
            header('Location: /admin/login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }

        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            exit('Invalid security token.');
        }

        $title = $this->postString('title');
        $description = $this->postString('description');
        $technologies = $this->postString('technologies');
        $projectUrl = $this->postString('project_url');
        $githubUrl = $this->postString('github_url');

        $sortOrder = filter_var(
            $this->postString('sort_order', '0'),
            FILTER_VALIDATE_INT
        );

        $errors = [];

        if ($title === '') {
            $errors[] = 'Project title is required.';
        }

        if ($description === '') {
            $errors[] = 'Project description is required.';
        }

        if ($sortOrder === false || $sortOrder < 0) {
            $errors[] = 'Sort order must be a non-negative integer.';
        }

        if ($projectUrl !== '' && !$this->isValidHttpUrl($projectUrl)) {
            $errors[] = 'Please enter a valid HTTP or HTTPS project URL.';
        }

        if ($githubUrl !== '' && !$this->isValidHttpUrl($githubUrl)) {
            $errors[] = 'Please enter a valid HTTP or HTTPS GitHub URL.';
        }

        $old = [
            'title' => $title,
            'description' => $description,
            'technologies' => $technologies,
            'project_url' => $projectUrl,
            'github_url' => $githubUrl,
            'sort_order' => $this->postString('sort_order', '0')
        ];

        if (!empty($errors)) {
            $this->render('admin/projects/create', [
                'title' => 'Create Project',
                'errors' => $errors,
                'old' => $old,
                'csrfToken' => Csrf::token()
            ]);
            return;
        }

        $slug = strtolower(trim(
            preg_replace('/[^A-Za-z0-9-]+/', '-', $title) ?? '',
            '-'
        ));

        $imagePath = null;

        try {
            $imagePath = $this->uploadProjectImage();

            $this->projectModel->create([
                'title' => $title,
                'slug' => $slug,
                'description' => $description,
                'image' => $imagePath,
                'technologies' => $technologies,
                'project_url' => $projectUrl ?: null,
                'github_url' => $githubUrl ?: null,
                'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
                'sort_order' => $sortOrder
            ]);

            header('Location: /admin/projects?created=1');
            exit;
        } catch (RuntimeException | PDOException $exception) {
            // Remove the uploaded image if saving the project fails.
            if ($imagePath !== null) {
                $this->deleteProjectImage($imagePath);
            }

            error_log($exception->getMessage());

            $errors[] = 'Could not save the project. Check the image and project details.';

            $this->render('admin/projects/create', [
                'title' => 'Create Project',
                'errors' => $errors,
                'old' => $old,
                'csrfToken' => Csrf::token()
            ]);
        }
    }

    private function uploadProjectImage(): ?string
    {
        if (!isset($_FILES['image'])) {
            return null;
        }

        $file = $_FILES['image'];

        // Validate the upload structure before accessing its fields.
        if (!is_array($file)) {
            throw new RuntimeException('Invalid upload data.');
        }

        $error = $file['error'] ?? null;
        $size = $file['size'] ?? null;
        $tmpName = $file['tmp_name'] ?? null;

        if (!is_int($error)) {
            throw new RuntimeException('Invalid upload error data.');
        }

        if ($error === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($error !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Image upload failed.');
        }

        if (
            !is_int($size) ||
            $size < 0 ||
            !is_string($tmpName) ||
            $tmpName === ''
        ) {
            throw new RuntimeException('Invalid uploaded file data.');
        }

        // Validate file size.
        if ($size > 2 * 1024 * 1024) {
            throw new RuntimeException('Image must not exceed 2 MB.');
        }

        // Validate temporary upload file.
        if (!is_uploaded_file($tmpName) || !is_file($tmpName)) {
            throw new RuntimeException('Invalid uploaded file.');
        }

        // Detect actual MIME type.
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($tmpName);

        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($allowedTypes[$mimeType])) {
            throw new RuntimeException(
                'Only JPG, PNG and WEBP images are allowed.'
            );
        }

        // Verify that the uploaded file is a valid image.
        $imageInfo = getimagesize($tmpName);

        if ($imageInfo === false) {
            throw new RuntimeException('Invalid image file.');
        }

        // Validate image dimensions.
        $width = $imageInfo[0];
        $height = $imageInfo[1];

        if ($width > 5000 || $height > 5000) {
            throw new RuntimeException(
                'Image dimensions must not exceed 5000 x 5000 pixels.'
            );
        }

        // Limit total image pixels.
        if (($width * $height) > 12000000) {
            throw new RuntimeException('Image resolution is too large.');
        }

        // Create upload directory if necessary.
        $uploadDirectory = BASE_PATH . '/public/uploads/projects';

        if (!is_dir($uploadDirectory)) {
            if (
                !mkdir($uploadDirectory, 0755, true) &&
                !is_dir($uploadDirectory)
            ) {
                throw new RuntimeException(
                    'Could not create upload directory.'
                );
            }
        }

        // Generate a random filename.
        $fileName = bin2hex(random_bytes(16))
            . '.' . $allowedTypes[$mimeType];

        $destination = $uploadDirectory . '/' . $fileName;

        // Move uploaded image.
        if (!move_uploaded_file($tmpName, $destination)) {
            throw new RuntimeException(
                'Could not save uploaded image.'
            );
        }

        return '/uploads/projects/' . $fileName;
    }

    public function edit(): void
    {
        if (empty($_SESSION['admin_id'])) {
            header('Location: /admin/login');
            exit;
        }

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id || $id < 1) {
            http_response_code(400);
            exit('Invalid project ID.');
        }

        $project = $this->projectModel->findById($id);

        if (!$project) {
            http_response_code(404);
            exit('Project not found.');
        }

        $this->render('admin/projects/edit', [
            'title' => 'Edit Project',
            'project' => $project,
            'errors' => [],
            'csrfToken' => Csrf::token()
        ]);
    }

    public function update(): void
    {
        if (empty($_SESSION['admin_id'])) {
            header('Location: /admin/login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }

        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            exit('Invalid security token.');
        }

        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);

        if (!$id || $id < 1) {
            http_response_code(400);
            exit('Invalid project ID.');
        }

        $project = $this->projectModel->findById($id);

        if (!$project) {
            http_response_code(404);
            exit('Project not found.');
        }

        $title = $this->postString('title');
        $description = $this->postString('description');
        $technologies = $this->postString('technologies');
        $projectUrl = $this->postString('project_url');
        $githubUrl = $this->postString('github_url');

        $sortOrder = filter_var(
            $this->postString('sort_order', '0'),
            FILTER_VALIDATE_INT
        );

        $errors = [];

        if ($title === '') {
            $errors[] = 'Project title is required.';
        }

        if ($description === '') {
            $errors[] = 'Project description is required.';
        }

        if ($sortOrder === false || $sortOrder < 0) {
            $errors[] = 'Sort order must be a non-negative integer.';
        }

        if ($projectUrl !== '' && !$this->isValidHttpUrl($projectUrl)) {
            $errors[] = 'Please enter a valid HTTP or HTTPS project URL.';
        }

        if ($githubUrl !== '' && !$this->isValidHttpUrl($githubUrl)) {
            $errors[] = 'Please enter a valid HTTP or HTTPS GitHub URL.';
        }

        if (!empty($errors)) {
            $this->render('admin/projects/edit', [
                'title' => 'Edit Project',
                'project' => array_merge($project, [
                    'title' => $title,
                    'description' => $description,
                    'technologies' => $technologies,
                    'project_url' => $projectUrl,
                    'github_url' => $githubUrl,
                    'sort_order' => $this->postString('sort_order', '0'),
                    'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
                ]),
                'errors' => $errors,
                'csrfToken' => Csrf::token()
            ]);
            return;
        }

        $newImagePath = null;

        try {
            $newImagePath = $this->uploadProjectImage();

            $imagePath = $newImagePath ?? $project['image'];

            $slug = strtolower(trim(
                preg_replace('/[^A-Za-z0-9-]+/', '-', $title) ?? '',
                '-'
            ));

            $this->projectModel->update($id, [
                'title' => $title,
                'slug' => $slug,
                'description' => $description,
                'image' => $imagePath,
                'technologies' => $technologies,
                'project_url' => $projectUrl ?: null,
                'github_url' => $githubUrl ?: null,
                'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
                'sort_order' => $sortOrder
            ]);

            // Remove the old image only after the database update succeeds.
            if ($newImagePath !== null && !empty($project['image'])) {
                $this->deleteProjectImage($project['image']);
            }

            header('Location: /admin/projects?updated=1');
            exit;
        } catch (RuntimeException | PDOException $exception) {
            // Remove a newly uploaded image if the update fails.
            if ($newImagePath !== null) {
                $this->deleteProjectImage($newImagePath);
            }

            error_log($exception->getMessage());

            $errors[] = 'Could not update the project. Check the details and image.';

            $this->render('admin/projects/edit', [
                'title' => 'Edit Project',
                'project' => array_merge($project, [
                    'title' => $title,
                    'description' => $description,
                    'technologies' => $technologies,
                    'project_url' => $projectUrl,
                    'github_url' => $githubUrl,
                    'sort_order' => $this->postString('sort_order', '0'),
                    'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
                ]),
                'errors' => $errors,
                'csrfToken' => Csrf::token()
            ]);
        }
    }

    private function deleteProjectImage(?string $imagePath): void
    {
        if (
            !$imagePath ||
            !str_starts_with($imagePath, '/uploads/projects/')
        ) {
            return;
        }

        $fileName = basename($imagePath);

        if ($fileName === '' || $fileName === '.' || $fileName === '..') {
            return;
        }

        $uploadDirectory = realpath(
            BASE_PATH . '/public/uploads/projects'
        );

        if ($uploadDirectory === false) {
            return;
        }

        $fullPath = realpath(
            $uploadDirectory . DIRECTORY_SEPARATOR . $fileName
        );

        if (
            $fullPath !== false &&
            str_starts_with(
                $fullPath,
                $uploadDirectory . DIRECTORY_SEPARATOR
            ) &&
            is_file($fullPath)
        ) {
            unlink($fullPath);
        }
    }

    public function delete(): void
    {
        if (empty($_SESSION['admin_id'])) {
            header('Location: /admin/login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }

        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            exit('Invalid security token.');
        }

        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);

        if (!$id || $id < 1) {
            http_response_code(400);
            exit('Invalid project ID.');
        }

        $project = $this->projectModel->findById($id);

        if (!$project) {
            header('Location: /admin/projects?error=notfound');
            exit;
        }

        try {
            $deleted = $this->projectModel->delete($id);

            if ($deleted && !empty($project['image'])) {
                $this->deleteProjectImage($project['image']);
            }

            header('Location: /admin/projects?deleted=1');
            exit;
        } catch (PDOException $exception) {
            error_log($exception->getMessage());

            header('Location: /admin/projects?error=delete');
            exit;
        }
    }

    private function postString(string $key, string $default = ''): string
    {
        $value = $_POST[$key] ?? $default;

        return is_string($value) ? trim($value) : $default;
    }

    private function isValidHttpUrl(string $url): bool
    {
        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            return false;
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));

        return in_array($scheme, ['http', 'https'], true);
    }
}
