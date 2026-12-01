<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use Throwable;

class Simulado
{
    // Grava o simulado e todas as respostas, ou nada (RF012)
    public static function salvar(int $usuarioId, ?int $temaId, array $respostas): int
    {
        $total = count($respostas);
        $acertos = count(array_filter($respostas, fn (array $r): bool => $r['acertou']));
        $nota = round($acertos / $total * 10, 2); // RN010

        $pdo = Database::connect();
        $pdo->beginTransaction();

        try {
            // A data vem do PHP, que está no horário da Bahia
            $stmt = $pdo->prepare(
                'INSERT INTO simulados (usuario_id, tema_id, total_questoes, acertos, nota, feito_em)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([$usuarioId, $temaId, $total, $acertos, $nota, date('Y-m-d H:i:s')]);
            $id = (int) $pdo->lastInsertId();

            foreach ($respostas as $resposta) {
                RespostaSimulado::create($pdo, ['simulado_id' => $id] + $resposta);
            }

            $pdo->commit();
        } catch (Throwable $erro) {
            $pdo->rollBack();
            throw $erro;
        }

        return $id;
    }

    // RN011: aprovado com 70% de acertos (conta com inteiros para não ter erro de arredondamento)
    public static function aprovado(int $acertos, int $total): bool
    {
        return $total > 0 && $acertos * 10 >= $total * 7;
    }

    // RN012: só encontra o simulado se ele for do usuário
    public static function findDoUsuario(int $id, int $usuarioId): ?array
    {
        $stmt = Database::connect()->prepare(
            'SELECT s.*, t.nome AS tema FROM simulados s LEFT JOIN temas t ON t.id = s.tema_id
             WHERE s.id = ? AND s.usuario_id = ?'
        );
        $stmt->execute([$id, $usuarioId]);

        return $stmt->fetch() ?: null;
    }

    // Simulados do usuário, do mais novo para o mais antigo (RF013)
    public static function historico(int $usuarioId): array
    {
        $stmt = Database::connect()->prepare(
            'SELECT s.*, t.nome AS tema FROM simulados s LEFT JOIN temas t ON t.id = s.tema_id
             WHERE s.usuario_id = ? ORDER BY s.feito_em DESC, s.id DESC'
        );
        $stmt->execute([$usuarioId]);

        return $stmt->fetchAll();
    }

    // RN012: só exclui se for do usuário (as respostas somem junto, por CASCADE)
    public static function delete(int $id, int $usuarioId): bool
    {
        $stmt = Database::connect()->prepare('DELETE FROM simulados WHERE id = ? AND usuario_id = ?');
        $stmt->execute([$id, $usuarioId]);

        return $stmt->rowCount() > 0;
    }

    // Números da tela inicial do aluno (sem simulados, as notas vêm NULL)
    public static function resumoDoUsuario(int $usuarioId): array
    {
        $stmt = Database::connect()->prepare(
            'SELECT COUNT(*) AS quantidade, AVG(nota) AS media, MAX(nota) AS melhor,
                    AVG(acertos * 10 >= total_questoes * 7) * 100 AS aprovacao
             FROM simulados WHERE usuario_id = ?'
        );
        $stmt->execute([$usuarioId]);

        return $stmt->fetch();
    }

    // O simulado mais recente do usuário, ou null se ele ainda não fez nenhum
    public static function ultimoDoUsuario(int $usuarioId): ?array
    {
        $stmt = Database::connect()->prepare(
            'SELECT s.*, t.nome AS tema FROM simulados s LEFT JOIN temas t ON t.id = s.tema_id
             WHERE s.usuario_id = ? ORDER BY s.feito_em DESC, s.id DESC LIMIT 1'
        );
        $stmt->execute([$usuarioId]);

        return $stmt->fetch() ?: null;
    }
}
