<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categoria;
use App\Models\Produto;
use App\Models\ProdutoColecao;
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
     * Display the responsive home view with mobile bottom navigation.
     */
    public function home()
    {
        return view('site.pages.home', $this->getHomeViewData());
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

        // obtem os produtos
        $produtos = Produto::with(['primeiraVariante.imagemProduto'])->limit(10)->get();

        return [
            'categorias' => $categorias,
            'tiposColecao' => $tiposColecao,
            'produtos' => $produtos,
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

        $variantesDaCor = VarianteProduto::query()
            ->where('produto_id', $id)
            ->where('cor_id', $primeiraCorId)
            ->where('ativo', true)
            ->with([
                'tamanho:id,nome,sistema,disponivel',
                'imagemProduto' => fn ($q) => $q->orderBy('ordem'),
            ])
            ->get();
        
        $imagensProduto = [];
        $tamanhosProduto = [];
       
        if (isset($variantesDaCor)) {
            foreach ($variantesDaCor as $variante) {
                if($variante->imagemProduto && $variante->imagemProduto->isNotEmpty()) {
                    foreach($variante->imagemProduto as $img) {
                        $imagensProduto[] = asset('storage/' . $img->url_imagem);
                    }
                }

                // if($variante->tamanho) {
                //     $tamanhosProduto[] =  ['nome' => $variante->tamanho->nome, 'disponivel' => $variante->tamanho->disponivel?->value];
                // }
            }
        }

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
      
        return view('site.pages.produto', [
            'produto' => $produto,
            'variantes' => $variantesDaCor,
            'imagensProduto' => $imagensProduto,
            'tamanhos' => $tamanhosProduto,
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

    public function busca(Request $request) {
        $termoPesquisa = $request->query('q');
        $produtosExemplo = [
            [
                'titulo' => 'Calça Jeans Wide Leg Cintura Alta Lavagem Clara',
                'preco' => '159,90',
                'preco_antigo' => '219,90',
                'desconto' => '-27%',
                'tag' => null,
                'parcelas' => '6x de R$ 26,65 sem juros',
                'nota' => '4.9',
                'avaliacoes' => '318',
                'frete_gratis' => true,
                'cores' => ['#5b7fa6', '#253342', '#1f1f1f'],
                'imagem' => asset('storage/produtos/produto4.jpg'),
                'url' => url('/produtos/calca-jeans-wide-leg-cintura-alta'),
            ],
            [
                'titulo' => 'Calça Alfaiataria Reta Feminina com Bolsos Laterais',
                'preco' => '189,90',
                'preco_antigo' => '249,90',
                'desconto' => '-24%',
                'tag' => null,
                'parcelas' => '6x de R$ 31,65 sem juros',
                'nota' => '4.8',
                'avaliacoes' => '214',
                'frete_gratis' => true,
                'cores' => ['#1f1f1f', '#d6cfc2', '#6c757d'],
                'imagem' => asset('storage/produtos/produto6.jpg'),
                'url' => url('/produtos/calca-alfaiataria-reta-feminina'),
            ],
            [
                'titulo' => 'Calça Cargo Masculina Sarja Streetwear Bolsos Utilitários',
                'preco' => '149,90',
                'preco_antigo' => null,
                'desconto' => null,
                'tag' => 'Mais vendido',
                'parcelas' => '5x de R$ 29,98 sem juros',
                'nota' => '4.7',
                'avaliacoes' => '167',
                'frete_gratis' => true,
                'cores' => ['#4b5320', '#1f1f1f', '#c2b280'],
                'imagem' => asset('storage/produtos/produto5.jpg'),
                'url' => url('/produtos/calca-cargo-masculina-sarja'),
            ],
            [
                'titulo' => 'Calça Moletom Jogger Algodão Premium Unissex',
                'preco' => '119,90',
                'preco_antigo' => '149,90',
                'desconto' => '-20%',
                'tag' => null,
                'parcelas' => '4x de R$ 29,97 sem juros',
                'nota' => '4.8',
                'avaliacoes' => '409',
                'frete_gratis' => false,
                'cores' => ['#adb5bd', '#1f1f1f', '#2b3a4a'],
                'imagem' => asset('storage/produtos/produto7.jpg'),
                'url' => url('/produtos/calca-moletom-jogger-algodao'),
            ],
            [
                'titulo' => 'Calça Jeans Skinny Masculina Elastano Confort Azul Escuro',
                'preco' => '139,90',
                'preco_antigo' => '179,90',
                'desconto' => '-22%',
                'tag' => null,
                'parcelas' => '4x de R$ 34,97 sem juros',
                'nota' => '4.6',
                'avaliacoes' => '95',
                'frete_gratis' => true,
                'cores' => ['#253342', '#1f1f1f'],
                'imagem' => asset('storage/produtos/produto4.jpg'),
                'url' => url('/produtos/calca-jeans-skinny-masculina'),
            ],
            [
                'titulo' => 'Calça Pantalona Linho Misto Cintura Alta Verão',
                'preco' => '169,90',
                'preco_antigo' => null,
                'desconto' => null,
                'tag' => 'Lançamento',
                'parcelas' => '5x de R$ 33,98 sem juros',
                'nota' => '4.9',
                'avaliacoes' => '84',
                'frete_gratis' => true,
                'cores' => ['#e8dfd1', '#ffffff', '#1f1f1f'],
                'imagem' => asset('storage/produtos/produto7.jpg'),
                'url' => url('/produtos/calca-pantalona-linho-misto'),
            ],
            [
                'titulo' => 'Calça Chino Masculina Slim Fit Sarja Casual',
                'preco' => '154,90',
                'preco_antigo' => '199,90',
                'desconto' => '-23%',
                'tag' => null,
                'parcelas' => '5x de R$ 30,98 sem juros',
                'nota' => '4.7',
                'avaliacoes' => '132',
                'frete_gratis' => true,
                'cores' => ['#c2b280', '#2b3a4a', '#1f1f1f'],
                'imagem' => asset('storage/produtos/produto6.jpg'),
                'url' => url('/produtos/calca-chino-masculina-slim'),
            ],
            [
                'titulo' => 'Calça Mom Jeans Feminina Destroyed Barra Desfiada',
                'preco' => '144,90',
                'preco_antigo' => '189,90',
                'desconto' => '-24%',
                'tag' => null,
                'parcelas' => '4x de R$ 36,22 sem juros',
                'nota' => '4.8',
                'avaliacoes' => '256',
                'frete_gratis' => false,
                'cores' => ['#6f92b8', '#253342'],
                'imagem' => asset('storage/produtos/produto5.jpg'),
                'url' => url('/produtos/calca-mom-jeans-feminina'),
            ],
        ];

        return view('site.pages.busca', ['termoPesquisa' => $termoPesquisa, 'produtos' => $produtosExemplo]);
    }
    
}
