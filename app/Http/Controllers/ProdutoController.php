<?php

namespace App\Http\Controllers;

use App\Enums\TamanhoStatus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use App\Models\Categoria;
use App\Models\Cor;
use App\Models\Produto;
use App\Models\ProdutoColecao;
use App\Models\Tamanho;
use App\Models\TipoColecao;
use App\Models\VarianteProduto;

class ProdutoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('site.pages.inicio', $this->getHomeViewData());
    }

    /**
     * Load shared data for the store home views.
     */
    private function getHomeViewData(): array
    {
        // obtém as categorias ordenadas de 8 em 8 na coleção para o carrossel
        $categorias = Categoria::orderBy('id')->get()->chunk(8);

        // obtém tipo de coleção com as coleções e os produtos associados
        $hoje = now()->toDateString();

        $tiposColecao = TipoColecao::query()
            ->whereHas('colecoes', function ($colecaoQuery) use ($hoje) {
                $colecaoQuery->where('ativo', true)
                    ->where(function ($d) use ($hoje) {
                        $d->whereNull('data_inicio')->orWhereDate('data_inicio', '<=', $hoje);
                    })
                    ->where(function ($d) use ($hoje) {
                        $d->whereNull('data_fim')->orWhereDate('data_fim', '>=', $hoje);
                    })
                    ->whereHas('produtos', function ($produtoQuery) {
                        $produtoQuery->where('ativo', true)
                            ->where('produto_colecoes.destaque', true);
                    });
            })
            ->with([
                'colecoes' => function ($colecaoQuery) use ($hoje) {
                    $colecaoQuery->where('ativo', true)
                        ->where(function ($d) use ($hoje) {
                            $d->whereNull('data_inicio')->orWhereDate('data_inicio', '<=', $hoje);
                        })
                        ->where(function ($d) use ($hoje) {
                            $d->whereNull('data_fim')->orWhereDate('data_fim', '>=', $hoje);
                        })
                        ->orderBy('id')
                        ->with([
                            'produtos' => function ($produtoQuery) {
                                $produtoQuery->where('ativo', true)
                                    ->wherePivot('destaque', true)
                                    ->orderBy('produto_colecoes.ordem_exibicao')
                                    ->orderByDesc('produto_colecoes.created_at')
                                    ->with([
                                        'imagemProduto' => fn ($imgQuery) => $imgQuery->orderBy('ordem'),
                                    ])->limit(2);
                            },
                        ]);
                },
            ])
            ->orderBy('id')
            ->limit(2)
            ->get();

        // obtem os produtos com suas variantes ativas para o modal da página inicial
        $produtos = Produto::query()
            ->where('ativo', true)
            ->with([
                'marca:id,nome',
                'imagemProduto' => fn ($q) => $q->orderBy('ordem'),
                'primeiraVariante.imagemProduto' => fn ($q) => $q->orderBy('ordem'),
                'variantesProduto' => function ($query) {
                    $query->where('ativo', true)
                        ->orderBy('id')
                        ->with([
                            'cor:id,nome,codigo_hex',
                            'tamanho:id,nome,sistema,disponivel',
                            'imagemProduto' => fn ($q) => $q->orderBy('ordem'),
                        ]);
                },
            ])
            ->limit(10)
            ->get();

        $produtosModalData = $produtos->mapWithKeys(function ($produto) {
            return [$produto->id => $this->formatarProdutoParaModal($produto)];
        });

        // dd($produtosModalData);


        return [
            'categorias' => $categorias,
            'tiposColecao' => $tiposColecao,
            'produtos' => $produtos,
            'produtosModalData' => $produtosModalData,
        ];
    }

    /**
     * Format product and variant data for the home quick-view/cart modal.
     */
    private function formatarProdutoParaModal(Produto $produto): array
    {
        $fallbackImagem = asset('image/banner1.png');

        $imagensPorCor = $produto->variantesProduto
            ->groupBy(fn ($v) => $v->cor_id ?? 'sem_cor')
            ->map(function ($variantesDaCor) use ($fallbackImagem) {
                $imagens = $variantesDaCor
                    ->flatMap(fn ($v) => $v->imagemProduto)
                    ->sortBy('ordem')
                    ->unique('url_imagem')
                    ->pluck('url_imagem')
                    ->filter()
                    ->map(fn ($path) => asset('storage/' . $path))
                    ->values()
                    ->all();

                return !empty($imagens) ? $imagens : [$fallbackImagem];
            });

        $variantes = $produto->variantesProduto->values()->map(function ($variante, $index) use ($produto, $imagensPorCor) {
            $preco = (float) ($variante->preco ?? $produto->preco_base);
            $imagensVariante = $imagensPorCor->get($variante->cor_id ?? 'sem_cor');

            $vendidos = $variante->vendidos ?? (120 + (($produto->id * 37 + $variante->id * 19 + $index * 11) % 900));

            return [
                'id' => $variante->id,
                'sku' => $variante->sku ?: '-',
                'preco' => $preco,
                'preco_formatado' => number_format($preco, 2, ',', '.'),
                'vendidos' => $vendidos,
                'imagens' => $imagensVariante,
                'cor' => $variante->cor ? [
                    'id' => $variante->cor->id,
                    'nome' => $variante->cor->nome,
                    'codigo_hex' => $variante->cor->codigo_hex,
                ] : null,
                'tamanho' => $variante->tamanho ? [
                    'id' => $variante->tamanho->id,
                    'nome' => $variante->tamanho->nome,
                    'sistema' => $variante->tamanho->sistema,
                    'disponivel' => $variante->tamanho->disponivel?->value === 'active',
                ] : null,
            ];
        })->values()->all();

        return [
            'id' => $produto->id,
            'nome' => $produto->nome,
            'marca' => $produto->marca?->nome ?? 'FS Modas',
            'preco_base_formatado' => number_format((float) $produto->preco_base, 2, ',', '.'),
            'rate' => '4.9',
            'total_avaliacoes' => 318,
            'variantes' => $variantes,
            'url' => route('produto.show', ['id' => $produto->id]),
        ];
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {   
        $produto = Produto::query()
            ->where('ativo', true)
            ->with([
                'marca:id,nome',
                'categorias:id,nome',
                // 'imagemProduto' => fn ($query) => $query->orderBy('ordem'),
                'variantesProduto' => function ($query) {
                    $query->where('ativo', true)
                        ->with([
                            'cor:id,nome,codigo_hex',
                            'tamanho:id,nome,sistema,disponivel',
                            'imagemProduto' => fn ($q) => $q->orderBy('ordem'),
                            // 'estoques' => function ($q) {
                            //     $q->whereHas('deposito', fn ($d) => $d->where('ativo', true));
                            // },
                        ]);
                //         ->withSum([
                //             'estoques as estoque_disponivel_total' => fn (Builder $q) => $q->whereHas(
                //                 'deposito',
                //                 fn ($d) => $d->where('ativo', true)
                //             ),
                //         ], 'quantidade_disponivel');
                },
                // 'avaliacoes' => fn ($query) => $query->latest('data_avaliacao'),
            ])
            // ->withAvg('avaliacoes', 'nota')
            // ->withCount('avaliacoes')
            ->findOrFail($id);

        $primeiraCorId = VarianteProduto::query()
            ->where('produto_id', $id)
            ->where('ativo', true)
            ->orderBy('id')
            ->value('cor_id');

        $variantes = VarianteProduto::query()
            ->where('produto_id', $id)
            ->where('cor_id', $primeiraCorId)
            ->where('ativo', true)
            ->with([
                'tamanho:id,nome,sistema,disponivel',
                'imagemProduto' => fn ($q) => $q->orderBy('ordem'),
            ])
            ->orderBy('id')
            ->get();
       
        $imagens = $variantes
            ->flatMap(fn ($variante) => $variante->imagemProduto)
            ->sortBy('ordem')
            ->unique('url_imagem')
            ->map(fn ($img) => asset('storage/' . $img->url_imagem))
            ->values();

        // Agrupa cores e tamanhos disponíveis a partir das variações ativas
        $coresDisponiveis = $produto->variantesProduto
            ->pluck('cor')
            ->filter()
            ->unique('nome')
            ->values();

        $tamanhosDisponiveis = $produto->variantesProduto
            ->pluck('tamanho')
            ->filter()
            ->unique('nome')
            ->values();

        // dd($variantesDaCor);

        return view('site.pages.produto', [
            'produto' => $produto,
            'variantes' => $variantes,
            'imagensProduto' => $imagens,
            'coresDisponiveis' => $coresDisponiveis,
            'tamanhosDisponiveis' => $tamanhosDisponiveis,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function busca(Request $request)
    {
        $termoPesquisa = trim((string) $request->query('q', ''));
        $tokens = $this->extrairTermosBusca($termoPesquisa);

        $baseQuery = Produto::query()->where('produtos.ativo', true);

        if (!empty($tokens)) {
            $baseQuery->where(function ($query) use ($tokens) {
                foreach ($tokens as $token) {
                    $like = '%' . $token . '%';
                    $query->where(function ($subQuery) use ($like) {
                        $subQuery->where('produtos.nome', 'like', $like)
                            ->orWhere('produtos.descricao', 'like', $like)
                            ->orWhereHas('marca', fn ($q) => $q->where('nome', 'like', $like))
                            ->orWhereHas('categorias', fn ($q) => $q->where('nome', 'like', $like))
                            ->orWhereHas('variantesProduto', function ($vq) use ($like) {
                                $vq->where('ativo', true)
                                    ->where(function ($vSub) use ($like) {
                                        $vSub->where('sku', 'like', $like)
                                            ->orWhereHas('cor', fn ($cq) => $cq->where('nome', 'like', $like))
                                            ->orWhereHas('tamanho', fn ($tq) => $tq->where('nome', 'like', $like));
                                    });
                            });
                    });
                }
            });
        }

        $matchedProductIdsQuery = (clone $baseQuery)->select('produtos.id');

        // Categorias e quantidade de produtos associados
        $categorias = Categoria::query()
            ->select('categorias.id', 'categorias.nome')
            ->selectRaw('COUNT(DISTINCT produto_categoria.produto_id) as produtos_count')
            ->join('produto_categoria', 'categorias.id', '=', 'produto_categoria.categoria_id')
            ->where('categorias.ativo', true)
            ->whereIn('produto_categoria.produto_id', $matchedProductIdsQuery)
            ->groupBy('categorias.id', 'categorias.nome')
            ->orderByDesc('produtos_count')
            ->orderBy('categorias.nome')
            ->get();

        // Gêneros (Feminino, Masculino, Unissex e Infantil) com quantidade de produtos associados
        $generos = $this->contarProdutosPorGenero(clone $baseQuery);

        // Tamanhos sem repetição
        $ordemTamanhos = [
            'PP' => 1, 'P' => 2, 'M' => 3, 'G' => 4, 'GG' => 5, 'XGG' => 6,
            '34' => 7, '36' => 8, '38' => 9, '40' => 10, '42' => 11, '44' => 12, '46' => 13, '48' => 14,
        ];
        $tamanhos = Tamanho::query()
            ->select('tamanhos.nome')
            ->join('variante_produtos', 'tamanhos.id', '=', 'variante_produtos.tamanho_id')
            ->where('variante_produtos.ativo', true)
            ->where('tamanhos.disponivel', TamanhoStatus::ACTIVE->value)
            ->whereIn('variante_produtos.produto_id', (clone $baseQuery)->select('produtos.id'))
            ->distinct()
            ->pluck('tamanhos.nome')
            ->sortBy(fn ($nome) => $ordemTamanhos[strtoupper($nome)] ?? 999)
            ->values();

        // Cores sem repetição
        $cores = Cor::query()
            ->select('cores.nome')
            ->selectRaw('MIN(cores.codigo_hex) as codigo_hex')
            ->join('variante_produtos', 'cores.id', '=', 'variante_produtos.cor_id')
            ->where('variante_produtos.ativo', true)
            ->whereIn('variante_produtos.produto_id', (clone $baseQuery)->select('produtos.id'))
            ->groupBy('cores.nome')
            ->orderBy('cores.nome')
            ->get();

        // Aplica filtros adicionais selecionados pelo usuário
        $filteredQuery = clone $baseQuery;

        if ($request->filled('categoria')) {
            $categoriaFiltro = $request->query('categoria');
            $filteredQuery->whereHas('categorias', function ($q) use ($categoriaFiltro) {
                if (is_numeric($categoriaFiltro)) {
                    $q->where('categorias.id', (int) $categoriaFiltro);
                } else {
                    $q->where('categorias.nome', $categoriaFiltro);
                }
            });
        }

        $generosFiltro = array_filter((array) $request->query('genero', []));
        if (!empty($generosFiltro)) {
            $hasGeneroColumn = Schema::hasColumn('produtos', 'genero');
            $filteredQuery->where(function ($q) use ($generosFiltro, $hasGeneroColumn) {
                foreach ($generosFiltro as $genero) {
                    $generoLower = mb_strtolower((string) $genero);
                    if ($hasGeneroColumn) {
                        $q->orWhereRaw('LOWER(produtos.genero) = ?', [$generoLower]);
                    } else {
                        $like = '%' . $generoLower . '%';
                        $q->orWhere('produtos.nome', 'like', $like)
                            ->orWhere('produtos.descricao', 'like', $like)
                            ->orWhereHas('categorias', fn ($cq) => $cq->where('nome', 'like', $like));
                    }
                }
            });
        }

        $tamanhosFiltro = array_filter((array) $request->query('tamanho', []));
        if (!empty($tamanhosFiltro)) {
            $filteredQuery->whereHas('variantesProduto', function ($vq) use ($tamanhosFiltro) {
                $vq->where('ativo', true)
                    ->whereHas('tamanho', fn ($tq) => $tq->whereIn('nome', $tamanhosFiltro));
            });
        }

        $coresFiltro = array_filter((array) $request->query('cor', []));
        if (!empty($coresFiltro)) {
            $filteredQuery->whereHas('variantesProduto', function ($vq) use ($coresFiltro) {
                $vq->where('ativo', true)
                    ->whereHas('cor', fn ($cq) => $cq->whereIn('nome', $coresFiltro));
            });
        }

        if ($request->filled('preco_min')) {
            $filteredQuery->where('produtos.preco_base', '>=', (float) $request->query('preco_min'));
        }

        if ($request->filled('preco_max')) {
            $filteredQuery->where('produtos.preco_base', '<=', (float) $request->query('preco_max'));
        }

        // Ordenação por relevância (estilo Mercado Livre / Shein / Google) ou critério escolhido
        $ordenar = $request->query('ordenar', 'relevancia');
        match ($ordenar) {
            'menor_preco' => $filteredQuery->orderBy('produtos.preco_base', 'asc'),
            'maior_preco' => $filteredQuery->orderBy('produtos.preco_base', 'desc'),
            'lancamentos' => $filteredQuery->orderByDesc('produtos.created_at'),
            default => $termoPesquisa !== ''
                ? $filteredQuery->orderByRaw(
                    'CASE WHEN LOWER(produtos.nome) = ? THEN 1 WHEN LOWER(produtos.nome) LIKE ? THEN 2 WHEN LOWER(produtos.nome) LIKE ? THEN 3 ELSE 4 END',
                    [
                        mb_strtolower($termoPesquisa),
                        mb_strtolower($termoPesquisa) . '%',
                        '%' . mb_strtolower($termoPesquisa) . '%',
                    ]
                )->orderByDesc('produtos.created_at')
                : $filteredQuery->orderByDesc('produtos.created_at'),
        };

        $produtosPaginados = $filteredQuery
            ->with([
                'marca:id,nome',
                'categorias:id,nome',
                'imagemProduto' => fn ($q) => $q->orderBy('ordem'),
                'primeiraVariante.imagemProduto' => fn ($q) => $q->orderBy('ordem'),
                'variantesProduto' => function ($query) {
                    $query->where('ativo', true)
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

        $produtos = $produtosPaginados->getCollection()->map(function (Produto $produto) {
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
        })->values()->all();

        $produtosModalData = $produtosPaginados->getCollection()->mapWithKeys(function (Produto $produto) {
            return [$produto->id => $this->formatarProdutoParaModal($produto)];
        });

        return view('site.pages.busca', [
            'termoPesquisa' => $termoPesquisa,
            'produtos' => $produtos,
            'produtosPaginados' => $produtosPaginados,
            'totalProdutos' => $produtosPaginados->total(),
            'categorias' => $categorias,
            'generos' => $generos,
            'tamanhos' => $tamanhos,
            'cores' => $cores,
            'produtosModalData' => $produtosModalData,
        ]);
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

    /**
     * Return product variants, images, price, and SKU for a selected color via AJAX.
     */
    public function variantesPorCor(Request $request, string $id): JsonResponse
    {
        $validated = $request->validate([
            'cor_id' => ['required', 'integer'],
        ]);

        $produto = Produto::query()
            ->where('ativo', true)
            ->findOrFail($id);

        $variantes = VarianteProduto::query()
            ->where('produto_id', $produto->id)
            ->where('cor_id', $validated['cor_id'])
            ->where('ativo', true)
            ->with([
                'cor:id,nome,codigo_hex',
                'tamanho:id,nome,sistema,disponivel',
                'imagemProduto' => fn ($q) => $q->orderBy('ordem'),
            ])
            ->orderBy('id')
            ->get();

        if ($variantes->isEmpty()) {
            return response()->json([
                'message' => 'Nenhuma variante encontrada para a cor selecionada.',
            ], 404);
        }

        $imagens = $variantes
            ->flatMap(fn ($variante) => $variante->imagemProduto)
            ->sortBy('ordem')
            ->unique('url_imagem')
            ->map(fn ($img) => asset('storage/' . $img->url_imagem))
            ->values();

        $variantesFormatadas = $variantes->map(function ($variante) use ($produto) {
            $preco = (float) ($variante->preco ?? $produto->preco_base);

            return [
                'id' => $variante->id,
                'sku' => $variante->sku,
                'preco' => $preco,
                'preco_formatado' => number_format($preco, 2, ',', '.'),
                'preco_antigo_formatado' => number_format($preco * 1.25, 2, ',', '.'),
                'preco_pix_formatado' => number_format($preco * 0.95, 2, ',', '.'),
                'parcela_formatada' => number_format($preco / 6, 2, ',', '.'),
                'tamanho' => $variante->tamanho ? [
                    'id' => $variante->tamanho->id,
                    'nome' => $variante->tamanho->nome,
                    'sistema' => $variante->tamanho->sistema,
                    'disponivel' => $variante->tamanho->disponivel?->value === 'active',
                ] : null,
            ];
        })->values();

        return response()->json([
            'cor' => $variantes->first()->cor,
            'variante_padrao' => $variantesFormatadas->first(),
            'variantes' => $variantesFormatadas,
            'imagens' => $imagens,
        ]);
    }
    
}
