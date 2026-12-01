<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;

class Questao
{
    // Todas as questões com o nome do tema, com filtro opcional por tema (RF010)
    public static function all(?int $temaId = null): array
    {
        $sql = 'SELECT q.*, t.nome AS tema FROM questoes q JOIN temas t ON t.id = q.tema_id';
        $valores = [];

        if ($temaId !== null) {
            $sql .= ' WHERE q.tema_id = ?';
            $valores[] = $temaId;
        }

        $stmt = Database::connect()->prepare($sql . ' ORDER BY t.nome, q.id');
        $stmt->execute($valores);

        return $stmt->fetchAll();
    }

    // Uma questão pelo id, ou null se não existir
    public static function find(int $id): ?array
    {
        $stmt = Database::connect()->prepare('SELECT * FROM questoes WHERE id = ?');
        $stmt->execute([$id]);

        return $stmt->fetch() ?: null;
    }

    // Grava a questão e devolve o id criado
    public static function create(array $dados): int
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare(
            'INSERT INTO questoes (tema_id, enunciado, alternativa_a, alternativa_b, alternativa_c,
                                   alternativa_d, correta, explicacao)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute(self::valores($dados));

        return (int) $pdo->lastInsertId();
    }

    public static function update(int $id, array $dados): void
    {
        $stmt = Database::connect()->prepare(
            'UPDATE questoes SET tema_id = ?, enunciado = ?, alternativa_a = ?, alternativa_b = ?,
                    alternativa_c = ?, alternativa_d = ?, correta = ?, explicacao = ?
             WHERE id = ?'
        );
        $stmt->execute([...self::valores($dados), $id]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::connect()->prepare('DELETE FROM questoes WHERE id = ?');
        $stmt->execute([$id]);
    }

    // Valores na mesma ordem das colunas usadas no INSERT e no UPDATE
    private static function valores(array $dados): array
    {
        return [
            $dados['tema_id'],
            $dados['enunciado'],
            $dados['alternativa_a'],
            $dados['alternativa_b'],
            $dados['alternativa_c'],
            $dados['alternativa_d'],
            $dados['correta'],
            $dados['explicacao'],
        ];
    }

    // Todos os temas com a quantidade de questões (até os zerados) e o total geral
    public static function contarPorTema(): array
    {
        $temas = Database::connect()
            ->query(
                'SELECT t.id, t.nome, COUNT(q.id) AS quantidade
                 FROM temas t LEFT JOIN questoes q ON q.tema_id = t.id
                 GROUP BY t.id, t.nome ORDER BY t.nome'
            )
            ->fetchAll();

        return [
            'temas' => $temas,
            'total' => (int) array_sum(array_column($temas, 'quantidade')),
        ];
    }

    // Quantidade de questões de um tema (ou de todos)
    public static function contar(?int $temaId): int
    {
        $stmt = Database::connect()->prepare('SELECT COUNT(*) FROM questoes WHERE (? IS NULL OR tema_id = ?)');
        $stmt->execute([$temaId, $temaId]);

        return (int) $stmt->fetchColumn();
    }

    // Sorteia questões para o simulado, sem trazer a alternativa correta
    public static function sortear(?int $temaId, int $quantidade = 10): array
    {
        $stmt = Database::connect()->prepare(
            'SELECT id, enunciado, alternativa_a, alternativa_b, alternativa_c, alternativa_d
             FROM questoes WHERE (? IS NULL OR tema_id = ?) ORDER BY RAND() LIMIT ?'
        );
        $stmt->bindValue(1, $temaId, $temaId === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
        $stmt->bindValue(2, $temaId, $temaId === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
        $stmt->bindValue(3, $quantidade, PDO::PARAM_INT); // LIMIT precisa ser número
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Questões pelos ids (completas, usadas na correção)
    public static function findMany(array $ids): array
    {
        if (!$ids) {
            return [];
        }

        $marcadores = implode(', ', array_fill(0, count($ids), '?')); // ?, ?, ?...
        // FIELD mantém a ordem em que as questões foram sorteadas
        $stmt = Database::connect()->prepare(
            "SELECT * FROM questoes WHERE id IN ($marcadores) ORDER BY FIELD(id, $marcadores)"
        );
        $stmt->execute([...$ids, ...$ids]);

        return $stmt->fetchAll();
    }
}
