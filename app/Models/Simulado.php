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
}
