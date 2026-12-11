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
        $tipo_colecao = ['Tendência da Estação', 'Seleção Especial', 'Lançamentos'];
        $colecao = ['Tendência Verão 2027', 'Seleção Especial FS', 'Novidades de Dezembro'];
        $destaque = [true, false];

        foreach($tipo_colecao as $key => $tipo) {
            $tipo_colecao = TipoColecao::factory()->create([
                'nome' => $tipo,
            ]);

            Colecao::factory()->create([
                'tipo_colecao_id' => $tipo_colecao->id,
                'nome' => $colecao[$key],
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
