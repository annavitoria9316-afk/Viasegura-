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
}
