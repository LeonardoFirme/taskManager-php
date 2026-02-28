<?php
// app/Controllers/UserController.php

declare(strict_types=1);

require_once __DIR__ . '/../Models/User.php';
require_once __DIR__ . '/../../core/Security.php';

class UserController
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
    }

    public function profile(): void
    {
        $userModel = new User();
        $user = $userModel->findById((int)$_SESSION['user_id']);

        // Configuração para o layout dinâmico
        $title = "Meu Perfil";
        $view = "profile";
        require_once __DIR__ . '/../Views/layout.php';
    }

    public function update(): void
    {
        if (!Security::verifyCSRFToken($_POST['csrf_token'] ?? '')) {
            die("CSRF Failure");
        }

        $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS);
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'] ?? null;

        if ($name && $email) {
            $userModel = new User();
            $success = $userModel->update((int)$_SESSION['user_id'], $name, $email, $password ?: null);

            if ($success) {
                $_SESSION['user_name'] = $name;
                header('Location: /profile?success=1');
                exit;
            }
        }

        header('Location: /profile?error=1');
    }
}