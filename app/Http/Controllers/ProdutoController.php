<?php

namespace App\Http\Controllers;

use App\Services\ProdutoService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Enums\TamanhoStatus;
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
    private function getHomeViewData(ProdutoService $produtoService): array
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
            return [$produto->id => $produtoService->formatarProdutoParaModal($produto)];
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
