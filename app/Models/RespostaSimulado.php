<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;

class RespostaSimulado
{
    // Recebe o PDO de quem chamou para gravar dentro da mesma transação
    public static function create(PDO $pdo, array $dados): void
    {
        $stmt = $pdo->prepare(
            'INSERT INTO respostas_simulado (simulado_id, questao_id, resposta_marcada, acertou)
             VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([
            $dados['simulado_id'],
            $dados['questao_id'],
            $dados['resposta_marcada'], // null = em branco
            (int) $dados['acertou'],
        ]);
    }

    // Respostas de um simulado com os dados de cada questão
    public static function doSimulado(int $simuladoId): array
    {
        $stmt = Database::connect()->prepare(
            'SELECT r.questao_id, r.resposta_marcada, r.acertou, q.enunciado, q.alternativa_a,
                    q.alternativa_b, q.alternativa_c, q.alternativa_d, q.correta, q.explicacao
             FROM respostas_simulado r JOIN questoes q ON q.id = r.questao_id
             WHERE r.simulado_id = ? ORDER BY r.id'
        );
        $stmt->execute([$simuladoId]);

        return $stmt->fetchAll();
    }
}
