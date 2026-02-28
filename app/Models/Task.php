<?php
// app/Models/Task.php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';

class Task
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Lista apenas tarefas ATIVAS e processa o auto-arquivamento de 24h
     */
    public function getAllByUser(int $userId): array
    {
        // Lógica Automática: Tarefas concluídas há mais de 24 horas são arquivadas silenciosamente
        $this->db->prepare("
            UPDATE tasks
            SET is_archived = TRUE
            WHERE status = 'completed'
            AND completed_at <= (NOW() - INTERVAL 1 DAY)
            AND user_id = ?
        ")->execute([$userId]);

        $stmt = $this->db->prepare("
            SELECT * FROM tasks
            WHERE user_id = ? AND is_archived = FALSE
            ORDER BY
                CASE WHEN status = 'pending' THEN 0 ELSE 1 END ASC,
                due_date ASC,
                created_at DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Lista apenas tarefas ARQUIVADAS
     */
    public function getArchivedByUser(int $userId): array
    {
        $stmt = $this->db->prepare("
            SELECT * FROM tasks
            WHERE user_id = ? AND is_archived = TRUE
            ORDER BY completed_at DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Alterna o estado de arquivamento (Manual)
     */
    public function toggleArchive(int $id, int $userId): bool
    {
        $stmt = $this->db->prepare("UPDATE tasks SET is_archived = NOT is_archived WHERE id = ? AND user_id = ?");
        return $stmt->execute([$id, $userId]);
    }

    public function create(
        int $userId,
        string $title,
        ?string $description,
        ?string $dueDate,
        ?string $attachment,
        ?int $categoryId
    ): bool {
        $stmt = $this->db->prepare("
            INSERT INTO tasks (user_id, title, description, due_date, attachment, category_id)
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        return $stmt->execute([
            $userId, $title, $description, $dueDate, $attachment, $categoryId
        ]);
    }

    public function updateStatus(int $id, int $userId, string $status): bool
    {
        // Se status for concluído, grava o timestamp para o contador de 24h
        $completedAt = ($status === 'completed') ? date('Y-m-d H:i:s') : null;

        $stmt = $this->db->prepare("UPDATE tasks SET status = ?, completed_at = ? WHERE id = ? AND user_id = ?");
        return $stmt->execute([$status, $completedAt, $id, $userId]);
    }

    public function delete(int $id, int $userId): bool
    {
        $stmt = $this->db->prepare("SELECT attachment FROM tasks WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $userId]);
        $task = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($task && !empty($task['attachment'])) {
            $filePath = __DIR__ . '/../../public/uploads/' . $task['attachment'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        $stmt = $this->db->prepare("DELETE FROM tasks WHERE id = ? AND user_id = ?");
        return $stmt->execute([$id, $userId]);
    }
}