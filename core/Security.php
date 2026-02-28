<?php
// core/Security.php

declare(strict_types=1);

class Security
{
    public static function generateCSRFToken(): string
    {
        if (session_status() === PHP_SESSION_NONE) session_start();

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function verifyCSRFToken(?string $token): bool
    {
        if (session_status() === PHP_SESSION_NONE) session_start();

        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], (string)$token);
    }
}