<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Csrf;
use App\Models\Admin;

class AuthController extends Controller
{
    private Admin $adminModel;

    private const MAX_LOGIN_ATTEMPTS = 5;
    private const LOCKOUT_DURATION = 900; // 15 minutes

    public function __construct(Admin $adminModel)
    {
        $this->adminModel = $adminModel;
    }

    /**
     * Display and process the admin login form.
     */
    public function login(): void
    {
        $error = null;

        // Safely initialize login attempt tracking.
        $attempts = $_SESSION['login_attempts'] ?? 0;
        $lockoutUntil = $_SESSION['login_lockout_until'] ?? 0;

        $_SESSION['login_attempts'] = is_int($attempts) && $attempts >= 0
            ? $attempts
            : 0;

        $_SESSION['login_lockout_until'] = is_int($lockoutUntil) && $lockoutUntil >= 0
            ? $lockoutUntil
            : 0;

        // Reset attempts only when an actual lockout has expired.
        if (
            $_SESSION['login_lockout_until'] > 0 &&
            time() >= $_SESSION['login_lockout_until']
        ) {
            $_SESSION['login_attempts'] = 0;
            $_SESSION['login_lockout_until'] = 0;
        }

        // Process login form submission.
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (!Csrf::verify($_POST['csrf_token'] ?? null)) {

                $error = 'Invalid form submission. Please try again.';

            } elseif (time() < $_SESSION['login_lockout_until']) {

                $remaining = $_SESSION['login_lockout_until'] - time();
                $minutes = (int) ceil($remaining / 60);

                $error = "Too many failed attempts. Try again in {$minutes} minute(s).";

            } else {

                $emailInput = $_POST['email'] ?? '';
                $passwordInput = $_POST['password'] ?? '';

                $email = is_string($emailInput)
                    ? trim($emailInput)
                    : '';

                $password = is_string($passwordInput)
                    ? $passwordInput
                    : '';

                $admin = filter_var($email, FILTER_VALIDATE_EMAIL)
                    ? $this->adminModel->findByEmail($email)
                    : null;

                if (
                    $admin &&
                    is_string($admin['password'] ?? null) &&
                    password_verify($password, $admin['password'])
                ) {

                    // Successful login: reset failed attempts.
                    unset(
                        $_SESSION['login_attempts'],
                        $_SESSION['login_lockout_until']
                    );

                    // Prevent session fixation.
                    session_regenerate_id(true);

                    $_SESSION['admin_id'] = $admin['id'];
                    $_SESSION['admin_name'] = $admin['name'];

                    // Generate a fresh CSRF token.
                    unset($_SESSION['csrf_token']);

                    header('Location: /admin');
                    exit;
                }

                // Record failed login attempt.
                $_SESSION['login_attempts']++;

                if (
                    $_SESSION['login_attempts'] >= self::MAX_LOGIN_ATTEMPTS
                ) {

                    $_SESSION['login_lockout_until'] =
                        time() + self::LOCKOUT_DURATION;

                    $error = 'Too many failed attempts. Please try again in 15 minutes.';

                } else {

                    $remainingAttempts =
                        self::MAX_LOGIN_ATTEMPTS - $_SESSION['login_attempts'];

                    $error = "Incorrect email address or password. {$remainingAttempts} attempt(s) remaining.";
                }
            }
        }

        $this->render('admin/login', [
            'title' => 'Admin Login | My Portfolio',
            'error' => $error,
            'csrfToken' => Csrf::token(),
        ]);
    }

    /**
     * Log out the administrator.
     */
    public function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }

        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            exit('Invalid logout request.');
        }

        // Remove administrator session data.
        unset(
            $_SESSION['admin_id'],
            $_SESSION['admin_name'],
            $_SESSION['csrf_token'],
            $_SESSION['login_attempts'],
            $_SESSION['login_lockout_until']
        );

        // Regenerate session ID.
        session_regenerate_id(true);

        header('Location: /admin/login');
        exit;
    }
}
