<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;

class FormularioCampo
{
    // Campos do formulário na ordem da tela; 'lista' traz as opções separadas
    public static function doFormulario(int $formularioId): array
    {
        $stmt = Database::connect()->prepare(
            'SELECT * FROM formulario_campos WHERE formulario_id = ? ORDER BY ordem'
        );
        $stmt->execute([$formularioId]);

        $campos = $stmt->fetchAll();
        foreach ($campos as $i => $campo) {
            $campos[$i]['lista'] = $campo['opcoes'] === null ? [] : explode("\n", $campo['opcoes']);
        }

        return $campos;
    }

    // Apaga e recria os campos. Recebe o PDO para gravar na mesma transação do formulário
    public static function substituir(PDO $pdo, int $formularioId, array $campos): void
    {
        $pdo->prepare('DELETE FROM formulario_campos WHERE formulario_id = ?')->execute([$formularioId]);

        $stmt = $pdo->prepare(
            'INSERT INTO formulario_campos (formulario_id, rotulo, tipo, opcoes, obrigatorio, ordem)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        foreach ($campos as $i => $campo) {
            $stmt->execute([
                $formularioId,
                $campo['rotulo'],
                $campo['tipo'],
                $campo['opcoes'] === '' ? null : $campo['opcoes'],
                $campo['obrigatorio'],
                $i + 1,
            ]);
        }
    }
}
