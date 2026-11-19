<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Csrf;
use App\Models\ContactMessage;

class AdminMessagesController extends Controller
{
    private ContactMessage $contactModel;

    public function __construct(ContactMessage $contactModel)
    {
        $this->contactModel = $contactModel;
    }

    /**
     * Display all contact messages.
     */
    public function index(): void
    {
        if (empty($_SESSION['admin_id'])) {
            header('Location: /admin/login');
            exit;
        }

        $messages = $this->contactModel->getAll();

        $this->render('admin/messages/index', [
            'title' => 'Contact Messages',
            'messages' => $messages,
            'csrfToken' => Csrf::token()
        ]);
    }

    /**
     * View an individual contact message.
     */
    public function view(): void
    {
        if (empty($_SESSION['admin_id'])) {
            header('Location: /admin/login');
            exit;
        }

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id || $id < 1) {
            http_response_code(400);
            exit('Invalid message ID.');
        }

        $message = $this->contactModel->findById($id);

        if (!$message) {
            http_response_code(404);
            exit('Message not found.');
        }

        // Automatically mark unread messages as read.
        if ((int) $message['is_read'] === 0) {
            $this->contactModel->markAsRead($id);
            $message['is_read'] = 1;
        }

        $this->render('admin/messages/view', [
            'title' => 'View Message',
            'message' => $message,
            'csrfToken' => Csrf::token()
        ]);
    }

    /**
     * Toggle message read/unread status.
     */
    public function toggleReadStatus(): void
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

        $id = filter_var(
            $_POST['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$id || $id < 1) {
            http_response_code(400);
            exit('Invalid message ID.');
        }

        $message = $this->contactModel->findById($id);

        if (!$message) {
            http_response_code(404);
            exit('Message not found.');
        }

        if ((int) $message['is_read'] === 1) {
            $this->contactModel->markAsUnread($id);
        } else {
            $this->contactModel->markAsRead($id);
        }

        header('Location: /admin/messages?status=updated');
        exit;
    }

    /**
     * Delete a contact message.
     */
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

        $id = filter_var(
            $_POST['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$id || $id < 1) {
            http_response_code(400);
            exit('Invalid message ID.');
        }

        $message = $this->contactModel->findById($id);

        if (!$message) {
            header('Location: /admin/messages?status=not_found');
            exit;
        }

        $this->contactModel->delete($id);

        header('Location: /admin/messages?status=deleted');
        exit;
    }
}
