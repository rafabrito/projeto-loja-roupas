<?php

namespace App\Http\Controllers;

use App\Services\ProdutoService;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use App\Enums\TamanhoStatus;
use App\Models\Produto;
use App\Models\Categoria;
use App\Models\Cor;
use App\Models\Tamanho;
use App\Models\Marca;

class BuscaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function busca(Request $request, ProdutoService $produtoService)
    {
        $termoPesquisa = trim((string) $request->query('q', ''));
        $baseQuery = $this->criarBaseQueryBusca($termoPesquisa);
        $filtrosLaterais = $this->carregarFiltrosLateraisBusca(clone $baseQuery);

        $filteredQuery = $this->aplicarFiltrosBusca(clone $baseQuery, $request);
        $this->aplicarOrdenacaoBusca($filteredQuery, $request, $termoPesquisa);

        $produtosPaginados = $this->paginarProdutosBusca($filteredQuery);
        $colecao = $produtosPaginados->getCollection();

        return view('site.pages.busca', [
            'termoPesquisa' => $termoPesquisa,
            'produtos' => $colecao->map(fn (Produto $p) => $this->formatarProdutoParaCard($p))->values()->all(),
            'produtosPaginados' => $produtosPaginados,
            'totalProdutos' => $produtosPaginados->total(),
            'marcas' => $filtrosLaterais['marcas'],
            'generos' => $filtrosLaterais['generos'],
            'tamanhos' => $filtrosLaterais['tamanhos'],
            'cores' => $filtrosLaterais['cores'],
            'produtosModalData' => $colecao->mapWithKeys(fn (Produto $p) => [$p->id => $produtoService->formatarProdutoParaModal($p)]),
        ]);
    }

    /**
     * Build the base active-product query with optional text search tokens.
     */
    private function criarBaseQueryBusca(string $termoPesquisa): Builder
    {
        $tokens = $this->extrairTermosBusca($termoPesquisa);

        return Produto::query()
            ->where('produtos.ativo', true)
            ->when(!empty($tokens), function (Builder $query) use ($tokens) {
                $query->where(function (Builder $q) use ($tokens) {
                    foreach ($tokens as $token) {
                        $like = '%' . $token . '%';
                        $q->where(function (Builder $sub) use ($like) {
                            $sub->where('produtos.nome', 'like', $like)
                                ->orWhere('produtos.descricao', 'like', $like)
                                ->orWhereHas('marca', fn (Builder $mq) => $mq->where('nome', 'like', $like))
                                ->orWhereHas('categorias', fn (Builder $cq) => $cq->where('nome', 'like', $like))
                                ->orWhereHas('variantesProduto', function (Builder $vq) use ($like) {
                                    $vq->where('ativo', true)
                                        ->where(function (Builder $vSub) use ($like) {
                                            $vSub->where('sku', 'like', $like)
                                                ->orWhereHas('cor', fn (Builder $cq) => $cq->where('nome', 'like', $like))
                                                ->orWhereHas('tamanho', fn (Builder $tq) => $tq->where('nome', 'like', $like));
                                        });
                                });
                        });
                    }
                });
            });
    }

    /**
     * Load sidebar facet options (brands, genres, sizes, colors) from the base query.
     */
    private function carregarFiltrosLateraisBusca(Builder $baseQuery): array
    {
        $matchedIds = (clone $baseQuery)->select('produtos.id');
        $ordemTamanhos = [
            'PP' => 1, 'P' => 2, 'M' => 3, 'G' => 4, 'GG' => 5, 'XGG' => 6,
            '34' => 7, '36' => 8, '38' => 9, '40' => 10, '42' => 11, '44' => 12, '46' => 13, '48' => 14,
        ];

        $marcas = Marca::query()
            ->select('marcas.id', 'marcas.nome')
            ->selectRaw('COUNT(produtos.marca_id) as produtos_count')
            ->join('produtos', 'produtos.marca_id', '=', 'marcas.id')
            ->where('produtos.ativo', true)
            ->whereIn('produtos.id', $matchedIds)
            ->groupBy('marcas.id', 'marcas.nome')
            ->orderByDesc('produtos_count')
            ->orderBy('marcas.nome')
            ->get();

        $tamanhos = Tamanho::query()
            ->select('tamanhos.nome')
            ->join('variante_produtos', 'tamanhos.id', '=', 'variante_produtos.tamanho_id')
            ->where('variante_produtos.ativo', true)
            ->where('tamanhos.disponivel', TamanhoStatus::ACTIVE->value)
            ->whereIn('variante_produtos.produto_id', $matchedIds)
            ->distinct()
            ->pluck('tamanhos.nome')
            ->sortBy(fn ($nome) => $ordemTamanhos[strtoupper($nome)] ?? 999)
            ->values();

        $cores = Cor::query()
            ->select('cores.nome')
            ->selectRaw('MIN(cores.codigo_hex) as codigo_hex')
            ->join('variante_produtos', 'cores.id', '=', 'variante_produtos.cor_id')
            ->where('variante_produtos.ativo', true)
            ->whereIn('variante_produtos.produto_id', $matchedIds)
            ->groupBy('cores.nome')
            ->orderBy('cores.nome')
            ->get();

        return [
            'marcas' => $marcas,
            'generos' => $this->contarProdutosPorGenero(clone $baseQuery),
            'tamanhos' => $tamanhos,
            'cores' => $cores,
        ];
    }

    /**
     * Apply query-string filters to the product search query.
     */
    private function aplicarFiltrosBusca(Builder $query, Request $request): Builder
    {
        $categorias = array_filter((array) $request->query('categoria', []));
        $marcas = array_filter((array) $request->query('marca', []));
        $generos = array_filter((array) $request->query('genero', []));
        $tamanhos = array_filter((array) $request->query('tamanho', []));
        $cores = array_filter((array) $request->query('cor', []));

        $query
            ->when(!empty($categorias), fn (Builder $q) => $this->filtrarRelacaoPorIdOuNome($q, 'categorias', 'categorias', $categorias))
            ->when(!empty($marcas), fn (Builder $q) => $this->filtrarRelacaoPorIdOuNome($q, 'marca', 'marcas', $marcas))
            ->when(!empty($generos), fn (Builder $q) => $this->filtrarPorGenero($q, $generos))
            ->when(!empty($tamanhos), fn (Builder $q) => $this->filtrarVariantePorAtributo($q, 'tamanho', $tamanhos))
            ->when(!empty($cores), fn (Builder $q) => $this->filtrarVariantePorAtributo($q, 'cor', $cores));

        $this->filtrarPorPreco($query, $request);
        $this->filtrarPorBeneficiosEAvaliacao($query, $request);

        return $query;
    }

    private function filtrarRelacaoPorIdOuNome(Builder $query, string $relacao, string $tabela, array $valores): void
    {
        $query->whereHas($relacao, function (Builder $rq) use ($tabela, $valores) {
            $rq->where(function (Builder $sub) use ($tabela, $valores) {
                foreach ($valores as $valor) {
                    if (is_numeric($valor)) {
                        $sub->orWhere("{$tabela}.id", (int) $valor);
                    } else {
                        $sub->orWhereRaw("LOWER({$tabela}.nome) = ?", [mb_strtolower((string) $valor)]);
                    }
                }
            });
        });
    }

    private function filtrarVariantePorAtributo(Builder $query, string $relacao, array $valores): void
    {
        $query->whereHas('variantesProduto', function (Builder $vq) use ($relacao, $valores) {
            $vq->where('ativo', true)
                ->whereHas($relacao, fn (Builder $aq) => $aq->whereIn('nome', $valores));
        });
    }

    private function filtrarPorGenero(Builder $query, array $generos): void
    {
        $hasGeneroColumn = Schema::hasColumn('produtos', 'genero');

        $query->where(function (Builder $q) use ($generos, $hasGeneroColumn) {
            foreach ($generos as $genero) {
                $generoLower = mb_strtolower((string) $genero);
                if ($hasGeneroColumn) {
                    $q->orWhereRaw('LOWER(produtos.genero) = ?', [$generoLower]);
                } else {
                    $like = '%' . $generoLower . '%';
                    $q->orWhere('produtos.nome', 'like', $like)
                        ->orWhere('produtos.descricao', 'like', $like)
                        ->orWhereHas('categorias', fn (Builder $cq) => $cq->where('nome', 'like', $like));
                }
            }
        });
    }

    private function filtrarPorPreco(Builder $query, Request $request): void
    {
        $precoMin = $request->query('preco_min');
        $precoMax = $request->query('preco_max');

        if ($request->filled('preco_min') && is_numeric($precoMin)) {
            $query->where('produtos.preco_base', '>=', (float) $precoMin);
        }

        if ($request->filled('preco_max') && is_numeric($precoMax)) {
            $query->where('produtos.preco_base', '<=', (float) $precoMax);
        }

        if ($request->filled('preco') && !$request->filled('preco_min') && !$request->filled('preco_max')) {
            $preco = trim((string) $request->query('preco'));
            if (str_contains($preco, '-')) {
                [$min, $max] = array_pad(explode('-', $preco, 2), 2, null);
                if (is_numeric($min)) {
                    $query->where('produtos.preco_base', '>=', (float) $min);
                }
                if (is_numeric($max)) {
                    $query->where('produtos.preco_base', '<=', (float) $max);
                }
            } elseif (is_numeric($preco)) {
                $query->where('produtos.preco_base', '<=', (float) $preco);
            }
        }
    }

    private function filtrarPorBeneficiosEAvaliacao(Builder $query, Request $request): void
    {
        if ($request->boolean('frete_gratis') && Schema::hasColumn('produtos', 'frete_gratis')) {
            $query->where('produtos.frete_gratis', true);
        }

        if ($request->boolean('promocao')) {
            if (Schema::hasColumn('produtos', 'promocao')) {
                $query->where('produtos.promocao', true);
            } elseif (Schema::hasColumn('produtos', 'preco_promocional')) {
                $query->whereNotNull('produtos.preco_promocional')
                    ->whereColumn('produtos.preco_promocional', '<', 'produtos.preco_base');
            }
        }

        $avaliacao = $request->query('avaliacao');
        if ($request->filled('avaliacao') && is_numeric($avaliacao)) {
            if (Schema::hasColumn('produtos', 'avaliacao')) {
                $query->where('produtos.avaliacao', '>=', (float) $avaliacao);
            } elseif (Schema::hasColumn('produtos', 'nota')) {
                $query->where('produtos.nota', '>=', (float) $avaliacao);
            }
        }
    }

    private function aplicarOrdenacaoBusca(Builder $query, Request $request, string $termoPesquisa): void
    {
        match ($request->query('ordenar', 'relevancia')) {
            'menor_preco' => $query->orderBy('produtos.preco_base', 'asc'),
            'maior_preco' => $query->orderBy('produtos.preco_base', 'desc'),
            'lancamentos' => $query->orderByDesc('produtos.created_at'),
            default => $termoPesquisa !== ''
                ? $query->orderByRaw(
                    'CASE WHEN LOWER(produtos.nome) = ? THEN 1 WHEN LOWER(produtos.nome) LIKE ? THEN 2 WHEN LOWER(produtos.nome) LIKE ? THEN 3 ELSE 4 END',
                    [
                        mb_strtolower($termoPesquisa),
                        mb_strtolower($termoPesquisa) . '%',
                        '%' . mb_strtolower($termoPesquisa) . '%',
                    ]
                )->orderByDesc('produtos.created_at')
                : $query->orderByDesc('produtos.created_at'),
        };
    }

    private function paginarProdutosBusca(Builder $query)
    {
        return $query
            ->with([
                'marca:id,nome',
                'categorias:id,nome',
                'imagemProduto' => fn ($q) => $q->orderBy('ordem'),
                'primeiraVariante.imagemProduto' => fn ($q) => $q->orderBy('ordem'),
                'variantesProduto' => function ($vq) {
                    $vq->where('ativo', true)
                        ->orderBy('id')
                        ->with([
                            'cor:id,nome,codigo_hex',
                            'tamanho:id,nome,sistema,disponivel',
                            'imagemProduto' => fn ($q) => $q->orderBy('ordem'),
                        ]);
                },
            ])
            ->paginate(5)
            ->withQueryString();
    }

    private function formatarProdutoParaCard(Produto $produto): array
    {
        $preco = (float) $produto->preco_base;
        $thumb = $produto->primeiraVariante?->imagemProduto?->first()?->url_imagem
            ?? $produto->imagemProduto->first()?->url_imagem;

        $coresProduto = $produto->variantesProduto
            ->pluck('cor')
            ->filter()
            ->unique('nome')
            ->pluck('codigo_hex')
            ->filter()
            ->values()
            ->all();

        return [
            'id' => $produto->id,
            'titulo' => $produto->nome,
            'preco' => number_format($preco, 2, ',', '.'),
            'preco_antigo' => null,
            'desconto' => null,
            'tag' => null,
            'parcelas' => '6x de R$ ' . number_format($preco / 6, 2, ',', '.') . ' sem juros',
            'nota' => '4.9',
            'avaliacoes' => '318',
            'frete_gratis' => true,
            'cores' => $coresProduto,
            'imagem' => $thumb ? asset('storage/' . $thumb) : asset('image/banner1.png'),
            'url' => route('produto.show', ['id' => $produto->id]),
        ];
    }

    /**
     * Extract normalized search tokens removing Portuguese stop-words.
     */
    private function extrairTermosBusca(string $termo): array
    {
        if ($termo === '') {
            return [];
        }

        $stopWords = ['de', 'da', 'do', 'das', 'dos', 'e', 'em', 'para', 'com', 'a', 'o', 'as', 'os'];
        $palavras = preg_split('/\s+/u', mb_strtolower($termo), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $filtradas = array_values(array_filter($palavras, fn ($p) => !in_array($p, $stopWords, true)));

        return !empty($filtradas) ? $filtradas : $palavras;
    }

    /**
     * Count matched products grouped by standard store genres.
     */
    private function contarProdutosPorGenero($baseQuery): array
    {
        $generosPadrao = ['Feminino', 'Masculino', 'Unissex', 'Infantil'];
        $hasGeneroColumn = Schema::hasColumn('produtos', 'genero');

        if ($hasGeneroColumn) {
            $contagens = (clone $baseQuery)
                ->selectRaw('LOWER(produtos.genero) as genero_key, COUNT(DISTINCT produtos.id) as total')
                ->whereNotNull('produtos.genero')
                ->groupBy('genero_key')
                ->pluck('total', 'genero_key');

            return array_map(function ($nome) use ($contagens) {
                $slug = Str::slug($nome);
                return [
                    'nome' => $nome,
                    'slug' => $slug,
                    'quantidade' => (int) ($contagens->get($slug) ?? 0),
                ];
            }, $generosPadrao);
        }

        return array_map(function ($nome) use ($baseQuery) {
            $slug = Str::slug($nome);
            $like = '%' . mb_strtolower($nome) . '%';
            $quantidade = (clone $baseQuery)
                ->where(function ($q) use ($like) {
                    $q->where('produtos.nome', 'like', $like)
                        ->orWhere('produtos.descricao', 'like', $like)
                        ->orWhereHas('categorias', fn ($cq) => $cq->where('nome', 'like', $like));
                })
                ->count();

            return [
                'nome' => $nome,
                'slug' => $slug,
                'quantidade' => $quantidade,
            ];
        }, $generosPadrao);
    }
}
