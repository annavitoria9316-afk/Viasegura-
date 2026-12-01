<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;

class Tema
{
    // Todos os temas em ordem alfabética
    public static function all(): array
    {
        return Database::connect()
            ->query('SELECT id, nome, descricao FROM temas ORDER BY nome')
            ->fetchAll();
    }

    // Um tema pelo id, ou null se não existir
    public static function find(int $id): ?array
    {
        $stmt = Database::connect()->prepare('SELECT id, nome, descricao FROM temas WHERE id = ?');
        $stmt->execute([$id]);

        return $stmt->fetch() ?: null;
    }
}
