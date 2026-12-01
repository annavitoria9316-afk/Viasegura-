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

    // Temas com a quantidade de conteúdos e de questões de cada um (RF006)
    public static function allComContagem(): array
    {
        return Database::connect()
            ->query(
                'SELECT t.id, t.nome, t.descricao,
                        (SELECT COUNT(*) FROM conteudos c WHERE c.tema_id = t.id) AS total_conteudos,
                        (SELECT COUNT(*) FROM questoes q WHERE q.tema_id = t.id) AS total_questoes
                 FROM temas t
                 ORDER BY t.nome'
            )
            ->fetchAll();
    }

    // O nome é único; ao editar, ignora o próprio tema
    public static function nomeExists(string $nome, ?int $ignorarId = null): bool
    {
        $stmt = Database::connect()->prepare('SELECT COUNT(*) FROM temas WHERE nome = ? AND id <> ?');
        $stmt->execute([$nome, $ignorarId ?? 0]);

        return $stmt->fetchColumn() > 0;
    }

    // Grava o tema e devolve o id criado
    public static function create(array $dados): int
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare('INSERT INTO temas (nome, descricao) VALUES (?, ?)');
        $stmt->execute([$dados['nome'], $dados['descricao']]);

        return (int) $pdo->lastInsertId();
    }

    public static function update(int $id, array $dados): void
    {
        $stmt = Database::connect()->prepare('UPDATE temas SET nome = ?, descricao = ? WHERE id = ?');
        $stmt->execute([$dados['nome'], $dados['descricao'], $id]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::connect()->prepare('DELETE FROM temas WHERE id = ?');
        $stmt->execute([$id]);
    }

    // RN007: o tema tem conteúdos ou questões ligados a ele?
    public static function temVinculos(int $id): bool
    {
        $stmt = Database::connect()->prepare(
            'SELECT (SELECT COUNT(*) FROM conteudos WHERE tema_id = ?)
                  + (SELECT COUNT(*) FROM questoes WHERE tema_id = ?)'
        );
        $stmt->execute([$id, $id]);

        return $stmt->fetchColumn() > 0;
    }
}
