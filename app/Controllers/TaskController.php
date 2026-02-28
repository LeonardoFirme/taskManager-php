<?php
// app/Controllers/TaskController.php

declare(strict_types=1);

require_once __DIR__ . '/../Models/Task.php';
require_once __DIR__ . '/../../core/Security.php';

class TaskController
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
        $taskModel = new Task();
        $tasks = $taskModel->getAllByUser((int)$_SESSION['user_id']);

        // Configuração para o layout dinâmico
        $title = "Dashboard";
        $view = "dashboard";
        require_once __DIR__ . '/../Views/layout.php';
    }

    public function archived(): void
    {
        $taskModel = new Task();
        $tasks = $taskModel->getArchivedByUser((int)$_SESSION['user_id']);

        // Configuração para o layout dinâmico
        $title = "Arquivo Morto";
        $view = "archived";
        require_once __DIR__ . '/../Views/layout.php';
    }

    public function archive(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $taskModel = new Task();
        $taskModel->toggleArchive($id, (int)$_SESSION['user_id']);
        header("Location: " . ($_SERVER['HTTP_REFERER'] ?? '/dashboard'));
    }

    public function store(): void
    {
        if (!Security::verifyCSRFToken($_POST['csrf_token'] ?? '')) die("CSRF Failure");
        $title = filter_input(INPUT_POST, 'title', FILTER_SANITIZE_SPECIAL_CHARS);
        $dueDate = $_POST['due_date'] ?: null;
        $category_id = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT) ?: null;
        $attachmentName = null;

        if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] === UPLOAD_ERR_OK) {
            $fileName = $_FILES['attachment']['name'];
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            if (in_array($fileExtension, ['jpg', 'png', 'pdf', 'docx', 'zip'])) {
                $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
                if (move_uploaded_file($_FILES['attachment']['tmp_name'], __DIR__ . '/../../public/uploads/' . $newFileName)) {
                    $attachmentName = $newFileName;
                }
            }
        }

        if ($title) {
            $taskModel = new Task();
            $taskModel->create((int)$_SESSION['user_id'], $title, null, $dueDate, $attachmentName, $category_id);
        }
        header('Location: /dashboard');
    }

    public function updateStatus(): void
    {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!Security::verifyCSRFToken($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '')) {
            echo json_encode(['success' => false]); exit;
        }
        $taskModel = new Task();
        $success = $taskModel->updateStatus((int)$input['id'], (int)$_SESSION['user_id'], $input['status']);
        header('Content-Type: application/json');
        echo json_encode(['success' => $success]);
        exit;
    }

    public function export(): void
    {
        $taskModel = new Task();
        $tasks = $taskModel->getAllByUser((int)$_SESSION['user_id']);
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename=export.csv');
        $output = fopen('php://output', 'w');
        fputcsv($output, ['ID', 'Titulo', 'Status', 'Prazo']);
        foreach ($tasks as $task) fputcsv($output, [$task['id'], $task['title'], $task['status'], $task['due_date']]);
        fclose($output); exit;
    }

    public function destroy(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        (new Task())->delete($id, (int)$_SESSION['user_id']);
        header('Location: /dashboard');
    }
}