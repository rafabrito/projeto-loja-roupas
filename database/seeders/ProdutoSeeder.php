<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Cor;
use App\Models\ImagemProduto;
use App\Models\Marca;
use App\Models\Produto;
use App\Models\Tamanho;
use App\Models\VarianteProduto;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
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
        $marcas = Marca::factory(5)->create();

        $marcas->each(function ($marca) use ($categorias) {
            Produto::factory(5)
                ->for($marca)
                ->create()
                ->each(function ($produto) use ($categorias) {
                    // Combinações únicas de cor e tamanho
                    $tamanhos = [
                        ['nome' => 'PP', 'sistema' => 'BRASIL'],
                        ['nome' => 'P', 'sistema' => 'BRASIL'], 
                        ['nome' => 'M', 'sistema' => 'BRASIL'], 
                        ['nome' => 'G', 'sistema' => 'BRASIL'], 
                        ['nome' => 'GG', 'sistema' => 'BRASIL'], 
                        // ['nome' => 'XGG', 'sistema' => 'BRASIL'],
                        // ['nome' => 'XS', 'sistema' => 'EUA'], 
                        // ['nome' => 'S', 'sistema' => 'EUA'], 
                        // ['nome' => 'M', 'sistema' => 'EUA'],
                        // ['nome' => 'L', 'sistema' => 'EUA'],
                        // ['nome' => 'XL', 'sistema' => 'EUA'], 
                        // ['nome' =>'XXL', 'sistema' => 'EUA'],
                    ];
                    
                    $cores = [
                        ['nome' => 'Preto', 'hex' => '#000000'],
                        ['nome' => 'Branco', 'hex' => '#FFFFFF'],
                        ['nome' => 'Azul Marinho', 'hex' => '#1B263B'],
                    ];

                    foreach($cores as $cor) {
                        $corInfo = Cor::factory()->create([
                            'nome' => $cor['nome'],
                            'codigo_hex' => $cor['hex'],
                        ]);
                        
                        $ordem = 1;
                        foreach($tamanhos as $tamanho) {
                            $tamanhoInfo = Tamanho::factory()->create([
                                'nome' => $tamanho['nome'],
                                'sistema' => $tamanho['sistema'],
                            ]);

                            $variacao = VarianteProduto::factory()->create([
                                'produto_id' => $produto->id,
                                'cor_id' => $corInfo->id,
                                'tamanho_id' => $tamanhoInfo->id,
                                'sku' => strtoupper(Str::random(3)) . '-' . $tamanhoInfo->nome . '-' . fake()->unique()->numerify('#####'),
                                'preco' => $produto->preco_base, // usará o preco_base
                                'peso' => fake()->randomFloat(2, 1.5, 5.9),
                                'ativo' => true,
                            ]);

                            // Lista imagens dentro de storage/app/public/produtos
                            $imagens = Storage::disk('public')->files('produtos');
                            
                            // retira a acentuação do nome do produto e separa as palavras
                            $nomeProduto = explode(' ', iconv('UTF-8', 'ASCII//TRANSLIT', strtolower($produto->nome)));

                            // Filtra apenas extensões válidas (opcional, evita .sgitignore ou arquivos ocultos)
                            $imagens = array_filter($imagens, fn ($file) => preg_match('/\.(jpg|jpeg|png|webp)$/i', $file));
                            $imagens = preg_grep('/'. preg_quote($nomeProduto[0], '/') .'/i', $imagens);

                            ImagemProduto::factory()->create([
                                'produto_id' => $produto->id,
                                'variante_produto_id' => $variacao->id,
                                'url_imagem' => $imagens ? fake()->randomElement($imagens) : null,
                                'ordem' => $ordem,
                            ]);

                            $ordem += 1;
                        }
                    }

                    // associa de 1 a 3 categorias aleatórias
                    $produto->categorias()->attach(
                        $categorias->filter(function ($query) use ($produto) {
                            $nome = explode(" ", Str::singular($query->nome));
                            // if(count($nome) == 2) {
                            //     return Str::contains($produto->nome, $nome);
                            // }
                            return Str::contains($produto->nome, $nome);
                            
                            // return Str::startsWith($produto->nome, $categoria->nome);
                        })
                        // ->random(rand(1, 2))
                        ->pluck('id')
                        ->toArray()
                    );
                });
            });
    }
        
}
