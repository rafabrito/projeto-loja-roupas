<?php

namespace Database\Seeders;

use App\Models\Colecao;
use App\Models\Produto;
use App\Models\ProdutoColecao;
use App\Models\TipoColecao;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TipoColecaoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tipo_colecoes = ['Tendência da Estação', 'Seleção Especial'];
        $colecoes = ['Tendência Verão 2027', 'Seleção Especial FS'];
        $descricao = ['Luxury In The Sun Midi Dress Pink | Hello Molly US', 'Neutral Waist Detail Wide Trousers – Mint Velvet', 'Rive | Elegant Lapel Blazer for Women – Ellison New York', 'Vestido Floral'];
        $destaque = [true, false];

        foreach($tipo_colecoes as $index =>  $tipo_colecao) {
            $tipo = TipoColecao::factory()->create([
                'nome' => $tipo_colecao,
            ]);

            Colecao::factory()->create([
                'tipo_colecao_id' => $tipo->id,
                'nome' => $colecoes[$index],
                'descricao' => fake()->unique()->randomElement($descricao),
                'data_inicio' => Carbon::now(),
                'data_fim' => Carbon::createFromDate(2027, 01, 11, 'America/Bahia'),
                'ativo' => true,
            ]);
        }

        $produtos = Produto::limit(10)->get();
        $colecoes = Colecao::all();

        $ordem = 1;
        foreach($produtos as $key => $produto) {  
            foreach($colecoes as $colecao) {
                ProdutoColecao::factory()->create([
                    'produto_id' => $produto->id,
                    'colecao_id' => $colecao->id,
                    'ordem_exibicao' => $ordem,
                    'destaque' => fake()->randomElement($destaque),
                ]);

                $ordem += 1;
            }
        }

    }
}
