<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;

class Usuario
{
    private const COLUNAS = 'id, nome, sobrenome, email, cpf, data_nascimento, perfil';

    // Lista os usuários, com busca por nome, e-mail ou CPF e filtro por perfil (RF004)
    public static function all(string $busca = '', string $perfil = ''): array
    {
        $sql = 'SELECT ' . self::COLUNAS . ' FROM usuarios WHERE 1 = 1';
        $valores = [];

        if ($busca !== '') {
            // addcslashes: faz % e _ serem buscados como texto comum
            $termo = '%' . addcslashes($busca, '%_\\') . '%';
            $sql .= " AND (CONCAT(nome, ' ', sobrenome) LIKE ? OR email LIKE ?";
            array_push($valores, $termo, $termo);

            // Só busca por CPF quando o texto tem apenas números, pontos e traço
            if (preg_match('/^[\d.\-\s]*\d[\d.\-\s]*$/', $busca)) {
                $sql .= ' OR cpf LIKE ?';
                $valores[] = '%' . preg_replace('/\D/', '', $busca) . '%';
            }
            $sql .= ')';
        }

        if ($perfil !== '') {
            $sql .= ' AND perfil = ?';
            $valores[] = $perfil;
        }

        $stmt = Database::connect()->prepare($sql . ' ORDER BY nome, sobrenome');
        $stmt->execute($valores);

        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connect()->prepare('SELECT ' . self::COLUNAS . ' FROM usuarios WHERE id = ?');
        $stmt->execute([$id]);

        return $stmt->fetch() ?: null;
    }

    // Usado no login: é a única busca que traz o hash da senha
    public static function findByEmail(string $email): ?array
    {
        $stmt = Database::connect()->prepare(
            'SELECT ' . self::COLUNAS . ', senha_hash FROM usuarios WHERE email = ?'
        );
        $stmt->execute([$email]);

        return $stmt->fetch() ?: null;
    }

    // RN001: ao editar, ignora o próprio usuário
    public static function emailExists(string $email, ?int $ignorarId = null): bool
    {
        $stmt = Database::connect()->prepare('SELECT COUNT(*) FROM usuarios WHERE email = ? AND id <> ?');
        $stmt->execute([$email, $ignorarId ?? 0]);

        return $stmt->fetchColumn() > 0;
    }

    public static function cpfExists(string $cpf, ?int $ignorarId = null): bool
    {
        $stmt = Database::connect()->prepare('SELECT COUNT(*) FROM usuarios WHERE cpf = ? AND id <> ?');
        $stmt->execute([$cpf, $ignorarId ?? 0]);

        return $stmt->fetchColumn() > 0;
    }

    // Grava o usuário e devolve o id criado
    public static function create(array $dados): int
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare(
            'INSERT INTO usuarios (nome, sobrenome, email, cpf, data_nascimento, senha_hash, perfil)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $dados['nome'],
            $dados['sobrenome'],
            $dados['email'],
            $dados['cpf'],
            $dados['data_nascimento'],
            password_hash($dados['senha'], PASSWORD_DEFAULT), // RNF001
            $dados['perfil'],
        ]);

        return (int) $pdo->lastInsertId();
    }

    // Atualiza os dados (sem a senha)
    public static function update(int $id, array $dados): void
    {
        $stmt = Database::connect()->prepare(
            'UPDATE usuarios SET nome = ?, sobrenome = ?, email = ?, perfil = ? WHERE id = ?'
        );
        $stmt->execute([$dados['nome'], $dados['sobrenome'], $dados['email'], $dados['perfil'], $id]);
    }

    public static function updateSenha(int $id, string $senha): void
    {
        $stmt = Database::connect()->prepare('UPDATE usuarios SET senha_hash = ? WHERE id = ?');
        $stmt->execute([password_hash($senha, PASSWORD_DEFAULT), $id]);
    }

    // Os simulados do usuário somem junto (ON DELETE CASCADE, RN013)
    public static function delete(int $id): void
    {
        $stmt = Database::connect()->prepare('DELETE FROM usuarios WHERE id = ?');
        $stmt->execute([$id]);
    }

    // RN013: autor de conteúdos não pode ser excluído
    public static function ehAutorDeConteudo(int $id): bool
    {
        $stmt = Database::connect()->prepare('SELECT COUNT(*) FROM conteudos WHERE autor_id = ?');
        $stmt->execute([$id]);

        return $stmt->fetchColumn() > 0;
    }
}
