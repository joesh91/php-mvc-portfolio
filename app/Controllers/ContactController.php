<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Csrf;
use App\Models\ContactMessage;
use PDOException;

class ContactController extends Controller
{
    private ContactMessage $contactModel;

    public function __construct(ContactMessage $contactModel)
    {
        $this->contactModel = $contactModel;
    }

    /**
     * Display the contact form.
     */
    public function index(): void
    {
        // Retrieve and clear one-time feedback messages.
        $flash = $_SESSION['contact_flash'] ?? [];

        unset($_SESSION['contact_flash']);

        $this->render('contact/index', [
            'title' => 'Contact Me',
            'csrfToken' => Csrf::token(),
            'errors' => is_array($flash['errors'] ?? null)
                ? $flash['errors']
                : [],
            'success' => ($flash['success'] ?? false) === true,
            'old' => is_array($flash['old'] ?? null)
                ? $flash['old']
                : []
        ]);
    }

    /**
     * Process contact form submission.
     */
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }

        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            exit('Invalid security token. Please refresh the page.');
        }

        // Safely retrieve submitted values.
        $name = $this->postString('name');
        $email = $this->postString('email');
        $subject = $this->postString('subject');
        $message = $this->postString('message');

        $errors = [];

        // Validate name.
        if ($name === '' || strlen($name) > 100) {
            $errors[] = 'Name is required and must not exceed 100 characters.';
        }

        // Validate email.
        if (
            $email === '' ||
            strlen($email) > 150 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            $errors[] = 'Please enter a valid email address.';
        }

        // Validate subject.
        if ($subject === '' || strlen($subject) > 150) {
            $errors[] = 'Subject is required and must not exceed 150 characters.';
        }

        // Validate message.
        if ($message === '' || strlen($message) > 5000) {
            $errors[] = 'Message is required and must not exceed 5000 characters.';
        }

        $old = [
            'name' => $name,
            'email' => $email,
            'subject' => $subject,
            'message' => $message
        ];

        // Redisplay form when validation fails.
        if (!empty($errors)) {
            $this->render('contact/index', [
                'title' => 'Contact Me',
                'csrfToken' => Csrf::token(),
                'errors' => $errors,
                'success' => false,
                'old' => $old
            ]);

            return;
        }

        try {
            $this->contactModel->create([
                'name' => $name,
                'email' => $email,
                'subject' => $subject,
                'message' => $message
            ]);

            // Store success message for the next request.
            $_SESSION['contact_flash'] = [
                'errors' => [],
                'success' => true,
                'old' => []
            ];

            // Redirect to prevent duplicate form submission.
            header('Location: /contact');
            exit;

        } catch (PDOException $exception) {

            error_log($exception->getMessage());

            $_SESSION['contact_flash'] = [
                'errors' => [
                    'Your message could not be sent. Please try again.'
                ],
                'success' => false,
                'old' => $old
            ];

            header('Location: /contact');
            exit;
        }
    }

    /**
     * Safely retrieve a string from POST data.
     */
    private function postString(string $key): string
    {
        $value = $_POST[$key] ?? '';

        return is_string($value) ? trim($value) : '';
    }
}
