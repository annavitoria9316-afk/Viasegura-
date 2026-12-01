<?php

declare(strict_types=1);

namespace App\Validators;

use App\Models\Conteudo;

class ConteudoValidator
{
    // Valor do banco => texto mostrado na tela
    public const TIPOS = ['videoaula' => 'Videoaula', 'dica' => 'Dica', 'artigo' => 'Artigo'];
    public const SITUACOES = ['rascunho' => 'Rascunho', 'publicado' => 'Publicado'];

    // Garante que os campos sejam texto, sem espaços nas pontas
    public static function normalizar(array $input): array
    {
        $dados = [];
        foreach (['titulo', 'tipo', 'tema_id', 'texto', 'video_url', 'situacao'] as $campo) {
            $valor = $input[$campo] ?? '';
            $dados[$campo] = is_string($valor) ? trim(mb_scrub($valor)) : '';
        }
        $dados['tema_id'] = (int) $dados['tema_id'];

        return $dados;
    }

    // Devolve os erros no formato campo => mensagem (vazio = tudo certo)
    public function validate(array $input): array
    {
        $errors = [];

        if ($input['titulo'] === '') {
            $errors['titulo'] = 'Informe o título.';
        } elseif (mb_strlen($input['titulo']) > 200) {
            $errors['titulo'] = 'O título pode ter no máximo 200 caracteres.';
        }

        if (!isset(self::TIPOS[$input['tipo']])) {
            $errors['tipo'] = 'Escolha o tipo do conteúdo.';
        }

        if ($input['tema_id'] <= 0) {
            $errors['tema_id'] = 'Escolha o tema.';
        }

        // Na videoaula o texto é opcional; nos outros tipos ele é o próprio conteúdo
        if ($input['texto'] === '' && $input['tipo'] !== 'videoaula') {
            $errors['texto'] = 'Escreva o texto do conteúdo.';
        } elseif (strlen($input['texto']) > 65535) {
            $errors['texto'] = 'O texto está longo demais.'; // limite da coluna TEXT (em bytes)
        }

        if ($input['video_url'] === '') {
            if ($input['tipo'] === 'videoaula') {
                $errors['video_url'] = 'Informe o link do vídeo da videoaula.';
            }
        } elseif (Conteudo::youtubeEmbed($input['video_url']) === null || mb_strlen($input['video_url']) > 255) {
            $errors['video_url'] = 'Informe um link válido do YouTube, começando com https://.';
        }

        if (!isset(self::SITUACOES[$input['situacao']])) {
            $errors['situacao'] = 'Escolha a situação.';
        }

        return $errors;
    }
}
