<?php

declare(strict_types=1);

namespace App\Validators;

class FormularioValidator
{
    // Valor do banco => texto mostrado na tela
    public const TIPOS = [
        'texto'       => 'Texto curto',
        'texto_longo' => 'Texto longo',
        'numero'      => 'Número',
        'email'       => 'E-mail',
        'data'        => 'Data',
        'selecao'     => 'Seleção (uma opção)',
        'multipla'    => 'Múltipla escolha (várias opções)',
        'sim_nao'     => 'Sim ou não',
    ];
    public const COM_OPCOES = ['selecao', 'multipla'];
    public const MAX_CAMPOS = 50;

    // Dados do formulário: textos sem espaços nas pontas e caixas marcadas como 1 ou 0
    public static function normalizar(array $input): array
    {
        return [
            'titulo'       => self::texto($input, 'titulo'),
            'descricao'    => self::texto($input, 'descricao'),
            'ativo'        => isset($input['ativo']) ? 1 : 0,
            'uma_resposta' => isset($input['uma_resposta']) ? 1 : 0,
        ];
    }

    // Campos montados na tela, na ordem em que chegaram (a mesma da tela)
    public static function normalizarCampos(mixed $campos): array
    {
        $lista = [];

        foreach (is_array($campos) ? $campos : [] as $campo) {
            if (!is_array($campo)) {
                continue;
            }
            $tipo = self::texto($campo, 'tipo');
            $linhas = preg_split('/\R/u', self::texto($campo, 'opcoes'));
            $opcoes = array_filter(array_map('trim', $linhas), fn (string $opcao): bool => $opcao !== '');

            $lista[] = [
                'rotulo'      => self::texto($campo, 'rotulo'),
                'tipo'        => $tipo,
                'opcoes'      => in_array($tipo, self::COM_OPCOES, true) ? implode("\n", $opcoes) : '',
                'obrigatorio' => isset($campo['obrigatorio']) ? 1 : 0,
            ];
        }

        return $lista;
    }

    // Devolve os erros no formato campo => mensagem (os dos campos usam a chave campos.0.rotulo).
    // $campos = null: o formulário já tem respostas e os campos não mudam.
    public function validate(array $dados, ?array $campos): array
    {
        $errors = [];

        if ($dados['titulo'] === '') {
            $errors['titulo'] = 'Informe o título.';
        } elseif (mb_strlen($dados['titulo']) > 150) {
            $errors['titulo'] = 'O título pode ter no máximo 150 caracteres.';
        }

        if (mb_strlen($dados['descricao']) > 2000) {
            $errors['descricao'] = 'A descrição pode ter no máximo 2000 caracteres.';
        }

        if ($campos === []) {
            $errors['campos'] = 'Adicione pelo menos um campo.';
        } elseif (count($campos ?? []) > self::MAX_CAMPOS) {
            $errors['campos'] = 'O formulário pode ter no máximo ' . self::MAX_CAMPOS . ' campos.';
        }

        foreach ($campos ?? [] as $n => $campo) {
            if ($campo['rotulo'] === '') {
                $errors["campos.$n.rotulo"] = 'Informe o rótulo do campo.';
            } elseif (mb_strlen($campo['rotulo']) > 150) {
                $errors["campos.$n.rotulo"] = 'O rótulo pode ter no máximo 150 caracteres.';
            }

            if (!isset(self::TIPOS[$campo['tipo']])) {
                $errors["campos.$n.tipo"] = 'Escolha um tipo da lista.';
            } elseif (in_array($campo['tipo'], self::COM_OPCOES, true)) {
                $erro = $this->erroOpcoes($campo['opcoes']);
                if ($erro !== null) {
                    $errors["campos.$n.opcoes"] = $erro;
                }
            }
        }

        return $errors;
    }

    private function erroOpcoes(string $texto): ?string
    {
        $opcoes = $texto === '' ? [] : explode("\n", mb_strtolower($texto));

        if (count($opcoes) < 2) {
            return 'Escreva pelo menos 2 opções, uma por linha.';
        }
        if (count($opcoes) !== count(array_unique($opcoes))) {
            return 'Existem opções repetidas.';
        }
        if (str_contains($texto, ';')) {
            return 'As opções não podem ter ponto e vírgula.'; // é o separador da múltipla escolha
        }

        return mb_strlen($texto) > 5000 ? 'As opções estão longas demais.' : null;
    }

    private static function texto(array $input, string $campo): string
    {
        $valor = $input[$campo] ?? '';

        return is_string($valor) ? trim(mb_scrub($valor)) : '';
    }
}
