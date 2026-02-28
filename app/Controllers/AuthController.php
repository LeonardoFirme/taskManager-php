<?php
// app/Controllers/AuthController.php

declare(strict_types=1);

require_once __DIR__ . '/../Models/User.php';

class AuthController
{
    public function showLogin(): void
    {
        require_once __DIR__ . '/../Views/auth/login.php';
    }

    public function login(): void
    {
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'] ?? '';

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if ($user && password_verify($password, $user['password'])) {
            session_start();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            header('Location: /dashboard');
            exit;
        }

        header('Location: /login?error=invalid_credentials');
    }

    public function logout(): void
    {
        session_start();
        session_destroy();
        header('Location: /login');
    }
}