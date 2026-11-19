<?php

declare(strict_types=1);

namespace App\Core;

class Csrf
{
    /**
     * Generate or retrieve the session's CSRF token.
     */
    public static function token(): string
    {
        if (
            !isset($_SESSION['csrf_token']) ||
            !is_string($_SESSION['csrf_token']) ||
            !preg_match('/^[a-f0-9]{64}$/', $_SESSION['csrf_token'])
        ) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    /**
     * Check whether a submitted token is valid.
     */
    public static function verify(mixed $token): bool
    {
        return is_string($token)
            && isset($_SESSION['csrf_token'])
            && is_string($_SESSION['csrf_token'])
            && preg_match('/^[a-f0-9]{64}$/', $_SESSION['csrf_token']) === 1
            && hash_equals($_SESSION['csrf_token'], $token);
    }
}
