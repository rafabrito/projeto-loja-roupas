<?php

namespace Database\Factories;

use App\Models\Produto;
use App\Models\VarianteProduto;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\VarianteProduto>
 */
class VarianteProdutoFactory extends Factory
{
    protected $model = VarianteProduto::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $tamanhos = ['P', 'M', 'G', 'GG'];
        $cores = [
            ['nome' => 'Preto', 'hex' => '#111111'],
            ['nome' => 'Branco', 'hex' => '#FFFFFF'],
            ['nome' => 'Off-White', 'hex' => '#F5F5F0'],
            ['nome' => 'Azul Marinho', 'hex' => '#1B2A4A'],
            ['nome' => 'Terracota', 'hex' => '#C85A32'],
            ['nome' => 'Cinza Mescla', 'hex' => '#8D99AE'],
            ['nome' => 'Verde Militar', 'hex' =>  '#4A5D23'],
            ['nome' => 'Vinho', 'hex' => '#720026'],
        ];

        // Lista imagens dentro de storage/app/public/produtos
        $imagens = Storage::disk('public')->files('produtos');

        // Filtra apenas extensões válidas (opcional, evita .gitignore ou arquivos ocultos)
        $imagens = array_filter($imagens, fn ($file) => preg_match('/\.(jpg|jpeg|png|webp)$/i', $file));
        $cor = fake()->randomElement($cores);
        $tamanho = fake()->randomElement($tamanhos);

        return [
            'produto_id' => Produto::factory(),
            'sku' => strtoupper(Str::random(3)) . '-' . $tamanho . '-' . fake()->unique()->numerify('#####'),
            'tamanho' => $tamanho,
            'nome_cor' => $cor['nome'],
            'hex_cor' => $cor['hex'],
            'imagem' =>  $imagens ? fake()->randomElement($imagens) : null,
            'preco' => null, // usará o preco_base
            'stock' => fake()->numberBetween(0, 60),
        ];
    }

    /** 
     * Define e garante que a variante tenha estoque disponível 
     */
    public function emStock() : static {
        return $this->state(fn (array $atributos) => [
            'stock' => fake()->numberBetween(5, 100),
        ]);
    }

    /** 
     * Define variante como esgotada
     */
    public function semStock() : static {
        return $this->state(fn (array $atributos) => [
            'stock' => 0,
        ]);
    }
}
