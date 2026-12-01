<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;
use PDOException;

class Configuracao
{
    // Valores usados enquanto o administrador não muda nada
    public const PADRAO = [
        'nome_site'     => 'Via Segura+',
        'titulo_home'   => 'Aprenda o trânsito na prática',
        'texto_home'    => 'O Via Segura+ ensina o Código de Trânsito Brasileiro com conteúdos por tema e simulados com correção automática.',
        'texto_rodape'  => 'Via Segura+ — IF Baiano, Campus Guanambi',
        'cor_principal' => '#198754',
    ];

    // Todas as configurações no formato chave => valor
    public static function todas(): array
    {
        try {
            $salvas = Database::connect()
                ->query('SELECT chave, valor FROM configuracoes')
                ->fetchAll(PDO::FETCH_KEY_PAIR);
        } catch (PDOException) {
            $salvas = []; // a tabela ainda não foi importada
        }

        return array_merge(self::PADRAO, array_intersect_key($salvas, self::PADRAO));
    }

    // Grava só as chaves conhecidas
    public static function salvar(array $dados): void
    {
        $stmt = Database::connect()->prepare(
            'INSERT INTO configuracoes (chave, valor) VALUES (?, ?) ON DUPLICATE KEY UPDATE valor = ?'
        );

        foreach (array_intersect_key($dados, self::PADRAO) as $chave => $valor) {
            $stmt->execute([$chave, $valor, $valor]);
        }
    }
}
