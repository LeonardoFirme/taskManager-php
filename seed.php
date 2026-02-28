<?php
// seed.php

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';

$db = Database::getConnection();

$name = "Leonardo Firme";
$email = "leo@email.com.br";
$password = password_hash('123456', PASSWORD_ARGON2ID);

$stmt = $db->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");

try {
    $stmt->execute([$name, $email, $password]);
    echo "Usuário de teste criado com sucesso!\n";
} catch (Exception $e) {
    echo "Erro ao criar usuário: " . $e->getMessage() . "\n";
}