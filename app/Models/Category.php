<?php
// app/Models/Category.php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';

class Category
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Retorna todas as categorias de um usuário específico
     */
    public function getAllByUser(int $userId): array
    {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE user_id = ? ORDER BY name ASC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Retorna todas as categorias (Global/Legacy)
     * Mantido para compatibilidade se necessário
     */
    public function getAll(): array
    {
        $stmt = $this->db->query("SELECT * FROM categories ORDER BY name ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Cria uma nova categoria personalizada
     */
    public function create(int $userId, string $name, string $color): bool
    {
        $stmt = $this->db->prepare("INSERT INTO categories (user_id, name, color) VALUES (?, ?, ?)");
        return $stmt->execute([$userId, $name, $color]);
    }

    /**
     * Remove uma categoria
     */
    public function delete(int $id, int $userId): bool
    {
        // Nota: Se houver tarefas vinculadas, o MySQL impedirá se houver restrição de FK,
        // ou definirá como NULL se configurado como SET NULL.
        $stmt = $this->db->prepare("DELETE FROM categories WHERE id = ? AND user_id = ?");
        return $stmt->execute([$id, $userId]);
    }
}