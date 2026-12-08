<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categoria;
use App\Models\Produto;

class SiteController extends Controller
{
    public function index() {
        // obtém as categorias ordenadas de 8 em 8 na coleção para o carrossel
        $categorias = Categoria::orderBy('id')->get()->chunk(8);
        
        // obtem os produtos
        $produtos = Produto::with('primeiraVariante')->limit(10)->get();

        return view('site.home', ['categorias' => $categorias, 'produtos' => $produtos ]);
    }

    public function search(Request $request) {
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
                'imagem' => asset('storage/tendencia_selecao/tendencia1.jpg'),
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
                'imagem' => asset('storage/tendencia_selecao/selecao_especial2.jpg'),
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
                'imagem' => asset('storage/tendencia_selecao/selecao_especial1.jpg'),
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
                'imagem' => asset('storage/tendencia_selecao/tendencia2.jpg'),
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
                'imagem' => asset('storage/tendencia_selecao/tendencia1.jpg'),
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
                'imagem' => asset('storage/tendencia_selecao/selecao_especial2.jpg'),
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
                'imagem' => asset('storage/tendencia_selecao/selecao_especial1.jpg'),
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
                'imagem' => asset('storage/tendencia_selecao/tendencia2.jpg'),
                'url' => url('/produtos/calca-mom-jeans-feminina'),
            ],
        ];

        return view('site.search', ['termoPesquisa' => $termoPesquisa, 'produtos' => $produtosExemplo]);
    }
    
}
