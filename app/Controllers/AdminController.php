<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Csrf;
use App\Models\ContactMessage;

class AdminController extends Controller
{
    private ContactMessage $contactModel;

    public function __construct(ContactMessage $contactModel)
    {
        $this->contactModel = $contactModel;
    }

    /**
     * Display the protected admin dashboard.
     */
    public function index(): void
    {
        // Only authenticated administrators can enter.
        if (empty($_SESSION['admin_id'])) {
            header('Location: /admin/login');
            exit;
        }

        // Get the number of unread contact messages.
        $unreadCount = $this->contactModel->getUnreadCount();

        // Safely retrieve the administrator name.
        $adminName = $_SESSION['admin_name'] ?? 'Administrator';

        if (!is_string($adminName) || trim($adminName) === '') {
            $adminName = 'Administrator';
        }

        // Display the admin dashboard.
        $this->render('admin/dashboard', [
            'title' => 'Admin Dashboard | My Portfolio',
            'adminName' => $adminName,
            'csrfToken' => Csrf::token(),
            'unreadCount' => $unreadCount,
        ]);
    }
}
