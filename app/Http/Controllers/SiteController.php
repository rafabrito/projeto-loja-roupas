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
        // dd($produtos);

        return view('site.home', ['categorias' => $categorias, 'produtos' => $produtos ]);
    }
    
}
