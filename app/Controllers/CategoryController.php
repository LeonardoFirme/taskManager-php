<?php
// app/Controllers/CategoryController.php

declare(strict_types=1);

require_once __DIR__ . '/../Models/Category.php';
require_once __DIR__ . '/../../core/Security.php';

class CategoryController
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
    }

    public function index(): void
    {
        $categoryModel = new Category();
        $categories = $categoryModel->getAllByUser((int)$_SESSION['user_id']);

        // Configuração para o layout dinâmico
        $title = "Categorias";
        $view = "categories";
        require_once __DIR__ . '/../Views/layout.php';
    }

    public function store(): void
    {
        if (!Security::verifyCSRFToken($_POST['csrf_token'] ?? '')) {
            die("Violação de CSRF.");
        }

        $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS);
        $color = filter_input(INPUT_POST, 'color', FILTER_SANITIZE_SPECIAL_CHARS) ?: 'blue';

        if ($name) {
            $categoryModel = new Category();
            $categoryModel->create((int)$_SESSION['user_id'], $name, $color);
        }

        header('Location: /categories');
    }

    public function destroy(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $categoryModel = new Category();
        $categoryModel->delete($id, (int)$_SESSION['user_id']);
        header('Location: /categories');
    }
}