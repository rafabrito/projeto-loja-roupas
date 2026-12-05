<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Produto;
use App\Models\VarianteProduto;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProdutoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categorias = Categoria::factory(16)->create();

        $categorias->each(function ($categoria) {
            Produto::factory(8)
                ->for($categoria)
                ->create()
                ->each(function ($produto){
                    // Combinações únicas de cor e tamanho
                    $tamanhos = ['P', 'M', 'G', 'GG'];
                    $cores = [
                        ['nome' => 'Preto', 'hex' => '#000000'],
                        ['nome' => 'Branco', 'hex' => '#FFFFFF'],
                        ['nome' => 'Azul Marinho', 'hex' => '#1B263B'],
                    ];

                    foreach($cores as $cor) {
                        foreach($tamanhos as $tamanho) {
                            VarianteProduto::factory()->create([
                                'produto_id' => $produto->id,
                                'tamanho' => $tamanho,
                                'nome_cor' => $cor['nome'],
                                'hex_cor' => $cor['hex'],
                                'preco' => $produto->base_price, // usará o preco_base
                                'stock' => fake()->numberBetween(0, 60),
                            ]);
                        }
                    }
                });
        });
    }
        
}
