<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use Throwable;

class Formulario
{
    // Todos os formulários com a quantidade de campos e de respostas (admin)
    public static function all(): array
    {
        return Database::connect()
            ->query(
                'SELECT f.*,
                        (SELECT COUNT(*) FROM formulario_campos c WHERE c.formulario_id = f.id) AS total_campos,
                        (SELECT COUNT(*) FROM formulario_respostas r WHERE r.formulario_id = f.id) AS total_respostas
                 FROM formularios f
                 ORDER BY f.criado_em DESC, f.id DESC'
            )
            ->fetchAll();
    }

    // Formulários abertos, dizendo se a pessoa já respondeu cada um
    public static function ativos(int $usuarioId): array
    {
        $stmt = Database::connect()->prepare(
            'SELECT f.*,
                    (SELECT COUNT(*) FROM formulario_campos c WHERE c.formulario_id = f.id) AS total_campos,
                    EXISTS (SELECT 1 FROM formulario_respostas r
                            WHERE r.formulario_id = f.id AND r.usuario_id = ?) AS respondido
             FROM formularios f
             WHERE f.ativo = 1
             ORDER BY f.criado_em DESC, f.id DESC'
        );
        $stmt->execute([$usuarioId]);

        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connect()->prepare('SELECT * FROM formularios WHERE id = ?');
        $stmt->execute([$id]);

        return $stmt->fetch() ?: null;
    }

    // Cria ($id null) ou atualiza o formulário e os campos dele, tudo na mesma transação
    public static function salvar(array $dados, array $campos, ?int $id = null): int
    {
        $pdo = Database::connect();
        $pdo->beginTransaction();

        try {
            $valores = [$dados['titulo'], $dados['descricao'], $dados['ativo'], $dados['uma_resposta']];

            if ($id === null) {
                $stmt = $pdo->prepare(
                    'INSERT INTO formularios (titulo, descricao, ativo, uma_resposta, autor_id, criado_em)
                     VALUES (?, ?, ?, ?, ?, ?)'
                );
                $stmt->execute([...$valores, $dados['autor_id'], date('Y-m-d H:i:s')]);
                $id = (int) $pdo->lastInsertId();
            } else {
                // Trava a linha: ninguém responde enquanto os campos são trocados
                $pdo->prepare('SELECT id FROM formularios WHERE id = ? FOR UPDATE')->execute([$id]);
                $stmt = $pdo->prepare(
                    'UPDATE formularios SET titulo = ?, descricao = ?, ativo = ?, uma_resposta = ? WHERE id = ?'
                );
                $stmt->execute([...$valores, $id]);
            }

            // Com respostas, os campos não mudam (apagar um campo apagaria as respostas dele)
            if (!self::temRespostas($id)) {
                FormularioCampo::substituir($pdo, $id, $campos);
            }

            $pdo->commit();
        } catch (Throwable $erro) {
            $pdo->rollBack();
            throw $erro;
        }

        return $id;
    }

    // Os campos e as respostas somem junto (ON DELETE CASCADE)
    public static function delete(int $id): void
    {
        $stmt = Database::connect()->prepare('DELETE FROM formularios WHERE id = ?');
        $stmt->execute([$id]);
    }

    public static function temRespostas(int $id): bool
    {
        $stmt = Database::connect()->prepare('SELECT COUNT(*) FROM formulario_respostas WHERE formulario_id = ?');
        $stmt->execute([$id]);

        return $stmt->fetchColumn() > 0;
    }
}
