<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;
use Throwable;

class TrilhaAula
{
    // Aulas da trilha na ordem, dizendo se a pessoa já concluiu cada uma
    public static function daTrilha(int $trilhaId, bool $somentePublicados, ?int $usuarioId = null): array
    {
        $stmt = Database::connect()->prepare(
            'SELECT a.id, a.conteudo_id, a.ordem, c.titulo, c.tipo, c.situacao, t.nome AS tema_nome,
                    EXISTS (SELECT 1 FROM progresso_aulas p
                            WHERE p.trilha_aula_id = a.id AND p.usuario_id = ?) AS concluida
             FROM trilha_aulas a
             JOIN conteudos c ON c.id = a.conteudo_id
             JOIN temas t ON t.id = c.tema_id
             WHERE a.trilha_id = ?' . ($somentePublicados ? " AND c.situacao = 'publicado'" : '') . '
             ORDER BY a.ordem, a.id'
        );
        $stmt->execute([$usuarioId ?? 0, $trilhaId]);

        return $stmt->fetchAll();
    }

    // Conteúdos que ainda não estão na trilha
    public static function conteudosDisponiveis(int $trilhaId): array
    {
        $stmt = Database::connect()->prepare(
            'SELECT c.id, c.titulo, c.tipo, c.situacao, t.nome AS tema_nome
             FROM conteudos c
             JOIN temas t ON t.id = c.tema_id
             WHERE c.id NOT IN (SELECT conteudo_id FROM trilha_aulas WHERE trilha_id = ?)
             ORDER BY t.nome, c.titulo'
        );
        $stmt->execute([$trilhaId]);

        return $stmt->fetchAll();
    }

    // Uma aula, com a situação da trilha e do conteúdo
    public static function find(int $id): ?array
    {
        $stmt = Database::connect()->prepare(
            'SELECT a.id, a.trilha_id, a.ordem, t.publicada, c.situacao
             FROM trilha_aulas a
             JOIN trilhas t ON t.id = a.trilha_id
             JOIN conteudos c ON c.id = a.conteudo_id
             WHERE a.id = ?'
        );
        $stmt->execute([$id]);

        return $stmt->fetch() ?: null;
    }

    // Coloca o conteúdo no fim da trilha. Devolve false se ele já estava nela
    public static function adicionar(int $trilhaId, int $conteudoId): bool
    {
        return self::naTrilha($trilhaId, function (PDO $pdo) use ($trilhaId, $conteudoId): bool {
            $stmt = $pdo->prepare('SELECT COALESCE(MAX(ordem), 0) + 1 FROM trilha_aulas WHERE trilha_id = ?');
            $stmt->execute([$trilhaId]);
            $ordem = (int) $stmt->fetchColumn();

            // IGNORE: o UNIQUE da tabela não deixa repetir o conteúdo
            $stmt = $pdo->prepare('INSERT IGNORE INTO trilha_aulas (trilha_id, conteudo_id, ordem) VALUES (?, ?, ?)');
            $stmt->execute([$trilhaId, $conteudoId, $ordem]);

            return $stmt->rowCount() > 0;
        });
    }

    // Tira a aula e renumera as outras
    public static function remover(array $aula): void
    {
        self::naTrilha($aula['trilha_id'], function (PDO $pdo, array $ids) use ($aula): void {
            $pdo->prepare('DELETE FROM trilha_aulas WHERE id = ?')->execute([$aula['id']]);
            self::gravarOrdem($pdo, array_values(array_diff($ids, [$aula['id']])));
        });
    }

    // Troca a aula de lugar com a vizinha de cima ou de baixo
    public static function mover(array $aula, string $direcao): void
    {
        self::naTrilha($aula['trilha_id'], function (PDO $pdo, array $ids) use ($aula, $direcao): void {
            $posicao = array_search($aula['id'], $ids, true);
            $vizinha = $posicao === false ? -1 : $posicao + ($direcao === 'cima' ? -1 : 1);

            if (isset($ids[$vizinha])) { // a primeira não sobe e a última não desce
                [$ids[$posicao], $ids[$vizinha]] = [$ids[$vizinha], $ids[$posicao]];
                self::gravarOrdem($pdo, $ids);
            }
        });
    }

    // Numera as aulas na ordem da lista: 1, 2, 3... (sem buracos)
    private static function gravarOrdem(PDO $pdo, array $ids): void
    {
        $stmt = $pdo->prepare('UPDATE trilha_aulas SET ordem = ? WHERE id = ?');

        foreach ($ids as $i => $id) {
            $stmt->execute([$i + 1, $id]);
        }
    }

    // Roda a mudança numa transação, com a trilha travada e os ids das aulas na ordem
    private static function naTrilha(int $trilhaId, callable $mudanca): mixed
    {
        $pdo = Database::connect();
        $pdo->beginTransaction();

        try {
            $pdo->prepare('SELECT id FROM trilhas WHERE id = ? FOR UPDATE')->execute([$trilhaId]);

            $stmt = $pdo->prepare('SELECT id FROM trilha_aulas WHERE trilha_id = ? ORDER BY ordem, id FOR UPDATE');
            $stmt->execute([$trilhaId]);

            $resultado = $mudanca($pdo, $stmt->fetchAll(PDO::FETCH_COLUMN));
            $pdo->commit();
        } catch (Throwable $erro) {
            $pdo->rollBack();
            throw $erro;
        }

        return $resultado;
    }

    // Marca a aula como concluída ou desmarca. Devolve true se ficou concluída
    public static function alternarConclusao(int $usuarioId, int $aulaId): bool
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare('DELETE FROM progresso_aulas WHERE usuario_id = ? AND trilha_aula_id = ?');
        $stmt->execute([$usuarioId, $aulaId]);

        if ($stmt->rowCount() > 0) {
            return false;
        }

        // IGNORE: dois cliques ao mesmo tempo não dão erro
        $pdo->prepare('INSERT IGNORE INTO progresso_aulas (usuario_id, trilha_aula_id, concluida_em) VALUES (?, ?, ?)')
            ->execute([$usuarioId, $aulaId, date('Y-m-d H:i:s')]);

        return true;
    }
}
