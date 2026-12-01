<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;
use PDOException;

// Consultas só de leitura, usadas nas telas do painel
class Painel
{
    // Números gerais do sistema (RF015)
    public static function totais(): array
    {
        $totais = Database::connect()
            ->query(
                "SELECT (SELECT COUNT(*) FROM usuarios WHERE perfil = 'aluno') AS alunos,
                        (SELECT COUNT(*) FROM usuarios WHERE perfil = 'instrutor') AS instrutores,
                        (SELECT COUNT(*) FROM conteudos WHERE situacao = 'publicado') AS publicados,
                        (SELECT COUNT(*) FROM conteudos WHERE situacao = 'rascunho') AS rascunhos,
                        (SELECT COUNT(*) FROM questoes) AS questoes,
                        (SELECT COUNT(*) FROM simulados) AS simulados,
                        (SELECT AVG(nota) FROM simulados) AS media"
            )
            ->fetch();

        return $totais + ['trilhas' => self::totalTrilhas()];
    }

    private static function totalTrilhas(): int
    {
        try {
            return (int) Database::connect()
                ->query('SELECT COUNT(*) FROM trilhas WHERE publicada = 1')
                ->fetchColumn();
        } catch (PDOException) {
            return 0; // a tabela ainda não foi importada
        }
    }

    // Os simulados mais recentes (tema NULL = todos os temas)
    public static function ultimosSimulados(int $limite = 5): array
    {
        $stmt = Database::connect()->prepare(
            "SELECT CONCAT(u.nome, ' ', u.sobrenome) AS aluno, t.nome AS tema, s.nota, s.feito_em
             FROM simulados s
             JOIN usuarios u ON u.id = s.usuario_id
             LEFT JOIN temas t ON t.id = s.tema_id
             ORDER BY s.feito_em DESC, s.id DESC
             LIMIT ?"
        );
        $stmt->bindValue(1, $limite, PDO::PARAM_INT); // o LIMIT exige número inteiro
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Quantidade, média e % de aprovação (nota >= 7) de cada aluno (RF014).
    // LEFT JOIN: o aluno que ainda não fez simulado também aparece
    public static function desempenhoPorAluno(): array
    {
        return Database::connect()
            ->query(
                "SELECT CONCAT(u.nome, ' ', u.sobrenome) AS nome,
                        COUNT(s.id) AS quantidade,
                        AVG(s.nota) AS media,
                        AVG(s.nota >= 7) * 100 AS aprovacao
                 FROM usuarios u
                 LEFT JOIN simulados s ON s.usuario_id = u.id
                 WHERE u.perfil = 'aluno'
                 GROUP BY u.id, u.nome, u.sobrenome
                 ORDER BY u.nome, u.sobrenome"
            )
            ->fetchAll();
    }

    // Quantidade e média dos alunos em cada tema (RF014)
    public static function desempenhoPorTema(): array
    {
        return Database::connect()
            ->query(
                "SELECT COALESCE(t.nome, 'Todos os temas') AS tema,
                        COUNT(*) AS quantidade,
                        AVG(s.nota) AS media
                 FROM simulados s
                 JOIN usuarios u ON u.id = s.usuario_id
                 LEFT JOIN temas t ON t.id = s.tema_id
                 WHERE u.perfil = 'aluno'
                 GROUP BY t.id, t.nome
                 ORDER BY t.nome"
            )
            ->fetchAll();
    }
}
