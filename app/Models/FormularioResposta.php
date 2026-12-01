<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use Throwable;

class FormularioResposta
{
    public static function jaRespondeu(int $formularioId, int $usuarioId): bool
    {
        $stmt = Database::connect()->prepare(
            'SELECT COUNT(*) FROM formulario_respostas WHERE formulario_id = ? AND usuario_id = ?'
        );
        $stmt->execute([$formularioId, $usuarioId]);

        return $stmt->fetchColumn() > 0;
    }

    // Grava a resposta e um item por campo ($itens: id do campo => valor).
    // Devolve false se a pessoa já respondeu um formulário de resposta única.
    public static function salvar(int $formularioId, int $usuarioId, array $itens): bool
    {
        $pdo = Database::connect();
        $pdo->beginTransaction();

        try {
            // Trava a linha para dois envios ao mesmo tempo não passarem juntos
            $stmt = $pdo->prepare('SELECT uma_resposta FROM formularios WHERE id = ? FOR UPDATE');
            $stmt->execute([$formularioId]);

            if ($stmt->fetchColumn() && self::jaRespondeu($formularioId, $usuarioId)) {
                $pdo->rollBack();
                return false;
            }

            $stmt = $pdo->prepare(
                'INSERT INTO formulario_respostas (formulario_id, usuario_id, enviado_em) VALUES (?, ?, ?)'
            );
            $stmt->execute([$formularioId, $usuarioId, date('Y-m-d H:i:s')]);
            $respostaId = (int) $pdo->lastInsertId();

            $stmt = $pdo->prepare(
                'INSERT INTO formulario_respostas_itens (resposta_id, campo_id, valor) VALUES (?, ?, ?)'
            );
            foreach ($itens as $campoId => $valor) {
                $stmt->execute([$respostaId, $campoId, $valor]);
            }

            $pdo->commit();
        } catch (Throwable $erro) {
            $pdo->rollBack();
            throw $erro;
        }

        return true;
    }
}
