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

    // Respostas em formato de tabela: uma linha por resposta, com valores[id do campo]
    public static function doFormulario(int $formularioId): array
    {
        $stmt = Database::connect()->prepare(
            "SELECT r.id, r.enviado_em, CONCAT(u.nome, ' ', u.sobrenome) AS nome, i.campo_id, i.valor
             FROM formulario_respostas r
             JOIN usuarios u ON u.id = r.usuario_id
             LEFT JOIN formulario_respostas_itens i ON i.resposta_id = r.id
             WHERE r.formulario_id = ?
             ORDER BY r.enviado_em DESC, r.id DESC"
        );
        $stmt->execute([$formularioId]);

        // A consulta traz uma linha por item; aqui elas são juntadas por resposta
        $tabela = [];
        foreach ($stmt->fetchAll() as $item) {
            $tabela[$item['id']] ??= [
                'nome'       => $item['nome'],
                'enviado_em' => $item['enviado_em'],
                'valores'    => [],
            ];
            $tabela[$item['id']]['valores'][$item['campo_id']] = $item['valor'];
        }

        return array_values($tabela);
    }
}
