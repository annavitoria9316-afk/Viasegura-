<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;

class Conteudo
{
    // Traz o conteúdo junto com o nome do tema e do autor
    private const SELECT = "SELECT c.id, c.tema_id, c.autor_id, c.titulo, c.tipo, c.texto, c.video_url,
                                   c.situacao, c.publicado_em, t.nome AS tema_nome,
                                   CONCAT(u.nome, ' ', u.sobrenome) AS autor_nome
                            FROM conteudos c
                            JOIN temas t ON t.id = c.tema_id
                            JOIN usuarios u ON u.id = c.autor_id";

    // Lista com filtros opcionais: tema, tipo, situacao e q (título) (RF008)
    public static function listar(array $filtros, bool $somentePublicados): array
    {
        $sql = self::SELECT . ' WHERE 1 = 1';
        $valores = [];

        if ($somentePublicados) {
            $sql .= " AND c.situacao = 'publicado'"; // RN006
        }

        // Os nomes das colunas são fixos; só os valores vêm do usuário
        foreach (['tema' => 'c.tema_id', 'tipo' => 'c.tipo', 'situacao' => 'c.situacao'] as $filtro => $coluna) {
            if (!empty($filtros[$filtro])) {
                $sql .= " AND $coluna = ?";
                $valores[] = $filtros[$filtro];
            }
        }

        if (($filtros['q'] ?? '') !== '') {
            // addcslashes: faz % e _ serem buscados como texto comum
            $sql .= ' AND c.titulo LIKE ?';
            $valores[] = '%' . addcslashes($filtros['q'], '%_\\') . '%';
        }

        $stmt = Database::connect()->prepare($sql . ' ORDER BY t.nome, c.titulo');
        $stmt->execute($valores);

        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connect()->prepare(self::SELECT . ' WHERE c.id = ?');
        $stmt->execute([$id]);

        return $stmt->fetch() ?: null;
    }

    // Grava o conteúdo e devolve o id criado
    public static function create(array $dados): int
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare(
            'INSERT INTO conteudos (tema_id, autor_id, titulo, tipo, texto, video_url, situacao, publicado_em)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $dados['tema_id'],
            $dados['autor_id'],
            $dados['titulo'],
            $dados['tipo'],
            $dados['texto'],
            $dados['video_url'] ?: null, // sem vídeo fica NULL
            $dados['situacao'],
            $dados['publicado_em'],
        ]);

        return (int) $pdo->lastInsertId();
    }

    // O autor não muda na edição
    public static function update(int $id, array $dados): void
    {
        $stmt = Database::connect()->prepare(
            'UPDATE conteudos
             SET tema_id = ?, titulo = ?, tipo = ?, texto = ?, video_url = ?, situacao = ?, publicado_em = ?
             WHERE id = ?'
        );
        $stmt->execute([
            $dados['tema_id'],
            $dados['titulo'],
            $dados['tipo'],
            $dados['texto'],
            $dados['video_url'] ?: null,
            $dados['situacao'],
            $dados['publicado_em'],
            $id,
        ]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::connect()->prepare('DELETE FROM conteudos WHERE id = ?');
        $stmt->execute([$id]);
    }

    // Converte o link do YouTube no endereço do player, ou null se não for válido.
    // Aceita youtube.com/watch?v=ID, youtu.be/ID e youtube.com/embed/ID
    public static function youtubeEmbed(?string $url): ?string
    {
        $padrao = '#^https?://(?:(?:www\.|m\.)?youtube\.com/(?:watch\?(?:[^\#]*&)?v=|embed/)|youtu\.be/)'
                . '([\w-]{11})(?:[?&\#/].*)?$#D';

        return preg_match($padrao, $url ?? '', $partes)
            ? 'https://www.youtube.com/embed/' . $partes[1]
            : null;
    }

    // Números da página inicial: só conta o que está publicado
    public static function numerosPublicados(): array
    {
        return Database::connect()
            ->query(
                "SELECT (SELECT COUNT(*) FROM conteudos WHERE situacao = 'publicado' AND tipo = 'videoaula') AS videoaulas,
                        (SELECT COUNT(*) FROM conteudos WHERE situacao = 'publicado' AND tipo = 'artigo') AS artigos,
                        (SELECT COUNT(*) FROM questoes) AS questoes,
                        (SELECT COUNT(*) FROM temas) AS temas"
            )
            ->fetch();
    }

    // Temas com a quantidade de conteúdos publicados de cada um
    public static function publicadosPorTema(): array
    {
        return Database::connect()
            ->query(
                "SELECT t.id, t.nome, t.descricao, COUNT(c.id) AS total
                 FROM temas t
                 LEFT JOIN conteudos c ON c.tema_id = t.id AND c.situacao = 'publicado'
                 GROUP BY t.id, t.nome, t.descricao
                 ORDER BY t.nome"
            )
            ->fetchAll();
    }

    // Próximo conteúdo publicado do mesmo tema, na ordem da lista, ou null se for o último
    public static function proximoDoTema(int $temaId, string $titulo, int $id): ?array
    {
        $stmt = Database::connect()->prepare(
            "SELECT id, titulo, tipo FROM conteudos
             WHERE tema_id = ? AND situacao = 'publicado' AND (titulo > ? OR (titulo = ? AND id > ?))
             ORDER BY titulo, id LIMIT 1"
        );
        $stmt->execute([$temaId, $titulo, $titulo, $id]);

        return $stmt->fetch() ?: null;
    }

    // Endereço da miniatura do vídeo no YouTube, ou null se o link não for válido
    public static function youtubeMiniatura(?string $url): ?string
    {
        $embed = self::youtubeEmbed($url);

        return $embed === null ? null : 'https://img.youtube.com/vi/' . basename($embed) . '/hqdefault.jpg';
    }
}
