<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;

class Trilha
{
    // Todas as trilhas com o tema e a quantidade de aulas (admin)
    public static function all(): array
    {
        return Database::connect()
            ->query(
                'SELECT t.*, te.nome AS tema_nome,
                        (SELECT COUNT(*) FROM trilha_aulas a WHERE a.trilha_id = t.id) AS total_aulas
                 FROM trilhas t
                 LEFT JOIN temas te ON te.id = t.tema_id
                 ORDER BY t.titulo'
            )
            ->fetchAll();
    }

    // Trilhas que o aluno pode estudar, com o total de aulas e quantas ele já concluiu.
    // Aula com o conteúdo em rascunho não conta
    public static function publicadasComProgresso(int $usuarioId): array
    {
        $stmt = Database::connect()->prepare(
            "SELECT t.id, t.titulo, t.descricao, te.nome AS tema_nome,
                    COUNT(c.id) AS total_aulas,
                    COUNT(CASE WHEN c.id IS NOT NULL THEN p.id END) AS concluidas
             FROM trilhas t
             LEFT JOIN temas te ON te.id = t.tema_id
             LEFT JOIN trilha_aulas a ON a.trilha_id = t.id
             LEFT JOIN conteudos c ON c.id = a.conteudo_id AND c.situacao = 'publicado'
             LEFT JOIN progresso_aulas p ON p.trilha_aula_id = a.id AND p.usuario_id = ?
             WHERE t.publicada = 1
             GROUP BY t.id, t.titulo, t.descricao, te.nome
             ORDER BY t.titulo"
        );
        $stmt->execute([$usuarioId]);

        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connect()->prepare(
            'SELECT t.*, te.nome AS tema_nome
             FROM trilhas t
             LEFT JOIN temas te ON te.id = t.tema_id
             WHERE t.id = ?'
        );
        $stmt->execute([$id]);

        return $stmt->fetch() ?: null;
    }

    // Grava a trilha e devolve o id criado
    public static function create(array $dados): int
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare(
            'INSERT INTO trilhas (titulo, descricao, tema_id, publicada, criado_em) VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $dados['titulo'],
            $dados['descricao'],
            $dados['tema_id'] ?: null, // sem tema fica NULL
            $dados['publicada'],
            date('Y-m-d H:i:s'),
        ]);

        return (int) $pdo->lastInsertId();
    }

    public static function update(int $id, array $dados): void
    {
        $stmt = Database::connect()->prepare(
            'UPDATE trilhas SET titulo = ?, descricao = ?, tema_id = ?, publicada = ? WHERE id = ?'
        );
        $stmt->execute([
            $dados['titulo'],
            $dados['descricao'],
            $dados['tema_id'] ?: null,
            $dados['publicada'],
            $id,
        ]);
    }

    // As aulas e o progresso somem junto (ON DELETE CASCADE)
    public static function delete(int $id): void
    {
        $stmt = Database::connect()->prepare('DELETE FROM trilhas WHERE id = ?');
        $stmt->execute([$id]);
    }

    // Trilha publicada em que a pessoa concluiu uma aula por último, ou null
    public static function maisRecenteDoUsuario(int $usuarioId): ?array
    {
        $stmt = Database::connect()->prepare(
            "SELECT t.id, t.titulo, te.nome AS tema_nome, COUNT(a.id) AS total_aulas, COUNT(p.id) AS concluidas
             FROM trilhas t
             LEFT JOIN temas te ON te.id = t.tema_id
             JOIN trilha_aulas a ON a.trilha_id = t.id
             JOIN conteudos c ON c.id = a.conteudo_id AND c.situacao = 'publicado'
             LEFT JOIN progresso_aulas p ON p.trilha_aula_id = a.id AND p.usuario_id = ?
             WHERE t.publicada = 1
             GROUP BY t.id, t.titulo, te.nome
             HAVING concluidas > 0
             ORDER BY MAX(p.concluida_em) DESC, MAX(p.id) DESC
             LIMIT 1"
        );
        $stmt->execute([$usuarioId]);

        return $stmt->fetch() ?: null;
    }
}
