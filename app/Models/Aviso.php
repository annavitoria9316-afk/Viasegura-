<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDOException;

class Aviso
{
    // Todos os avisos, cada um com a sua situação (admin)
    public static function all(): array
    {
        $avisos = Database::connect()
            ->query('SELECT * FROM avisos ORDER BY criado_em DESC, id DESC')
            ->fetchAll();

        foreach ($avisos as $i => $aviso) {
            $avisos[$i]['situacao'] = self::situacao($aviso);
        }

        return $avisos;
    }

    private static function situacao(array $aviso): string
    {
        $hoje = date('Y-m-d'); // no formato do banco, as datas podem ser comparadas como texto

        return match (true) {
            !$aviso['ativo']                                      => 'desativado',
            $aviso['inicio'] !== null && $aviso['inicio'] > $hoje => 'agendado',
            $aviso['fim'] !== null && $aviso['fim'] < $hoje       => 'expirado',
            default                                               => 'ativo',
        };
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connect()->prepare('SELECT * FROM avisos WHERE id = ?');
        $stmt->execute([$id]);

        return $stmt->fetch() ?: null;
    }

    // Avisos que a pessoa deve ver agora (perfil null = visitante)
    public static function ativosPara(?string $perfil): array
    {
        $publico = ['aluno' => 'alunos', 'instrutor' => 'instrutores'][$perfil ?? ''] ?? 'todos';
        $hoje = date('Y-m-d');

        try {
            $stmt = Database::connect()->prepare(
                "SELECT * FROM avisos
                 WHERE ativo = 1
                   AND publico IN ('todos', ?)
                   AND (inicio IS NULL OR inicio <= ?)
                   AND (fim IS NULL OR fim >= ?)
                 ORDER BY criado_em DESC, id DESC"
            );
            $stmt->execute([$publico, $hoje, $hoje]);

            return $stmt->fetchAll();
        } catch (PDOException) {
            return []; // a tabela ainda não foi importada
        }
    }

    // Grava o aviso e devolve o id criado
    public static function create(array $dados): int
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare(
            'INSERT INTO avisos (titulo, mensagem, tipo, publico, ativo, inicio, fim, criado_em)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([...self::valores($dados), date('Y-m-d H:i:s')]);

        return (int) $pdo->lastInsertId();
    }

    public static function update(int $id, array $dados): void
    {
        $stmt = Database::connect()->prepare(
            'UPDATE avisos
             SET titulo = ?, mensagem = ?, tipo = ?, publico = ?, ativo = ?, inicio = ?, fim = ?
             WHERE id = ?'
        );
        $stmt->execute([...self::valores($dados), $id]);
    }

    private static function valores(array $dados): array
    {
        return [
            $dados['titulo'],
            $dados['mensagem'],
            $dados['tipo'],
            $dados['publico'],
            $dados['ativo'],
            $dados['inicio'] ?: null, // sem data fica NULL
            $dados['fim'] ?: null,
        ];
    }

    public static function delete(int $id): void
    {
        $stmt = Database::connect()->prepare('DELETE FROM avisos WHERE id = ?');
        $stmt->execute([$id]);
    }

    // Ativa o aviso desativado e desativa o ativo
    public static function alternar(int $id): void
    {
        $stmt = Database::connect()->prepare('UPDATE avisos SET ativo = 1 - ativo WHERE id = ?');
        $stmt->execute([$id]);
    }
}
