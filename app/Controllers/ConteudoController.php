<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Conteudo;
use App\Models\Tema;
use App\Validators\ConteudoValidator;

class ConteudoController extends Controller
{
    // Lista com filtros (RF008): ?tema=1&tipo=dica&q=texto&situacao=rascunho
    public function index(): void
    {
        $this->requireInstrutor();

        $this->render('conteudos/index', [
            'title'     => 'Conteúdos',
            'conteudos' => Conteudo::listar($this->filtros(), false),
            'filtros'   => $this->filtros(),
            'temas'     => Tema::all(),
        ]);
    }

    // Lê os filtros da URL e descarta os valores inválidos
    private function filtros(): array
    {
        $ler = fn (string $campo): string => is_string($_GET[$campo] ?? null) ? trim(mb_scrub($_GET[$campo])) : '';

        return [
            'tema'     => (int) $ler('tema'),
            'tipo'     => isset(ConteudoValidator::TIPOS[$ler('tipo')]) ? $ler('tipo') : '',
            'situacao' => isset(ConteudoValidator::SITUACOES[$ler('situacao')]) ? $ler('situacao') : '',
            'q'        => $ler('q'),
        ];
    }
}
