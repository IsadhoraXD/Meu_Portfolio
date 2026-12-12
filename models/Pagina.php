<?php
// MODEL: disponibiliza os dados das páginas.
class Pagina
{
    public function buscar(string $slug): ?array
    {
        $paginas = [
            'inicio' => [
                'slug' => 'inicio',
                'titulo' => 'ISADHORA ARENDT',
                'descricao' => 'Explorando as fronteiras entre código e estética digital.'
            ],
            'sobre' => [
                'slug' => 'sobre',
                'titulo' => 'MEUS PROJETOS',
                'descricao' => 'Catálogos, jogos e sites, meus trabalhos mais variados que podem te inspirar (acesso via Github.)'
            ],
            'contato' => [
                'slug' => 'contato',
                'titulo' => 'GET IN TOUCH // CONTATO',
                'descricao' => 'Vamos criar algo incrível juntos? Entre em contato através dos canais abaixo.'
            ]
        ];

        return $paginas[$slug] ?? null;
    }
}