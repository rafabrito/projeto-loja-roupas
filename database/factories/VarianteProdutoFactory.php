<?php

namespace Database\Factories;

use App\Models\Produto;
use App\Models\VarianteProduto;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Factories\Factory;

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
        $tamanho = ['PP', 'P', 'M', 'G', 'GG', 'XG'];
        $cores = [
            ['nome' => 'Preto', 'hex' => '#111111'],
            ['nome' => 'Branco', 'hex' => '#FFFFFF'],
            ['nome' => 'Off-White', 'hex' => '#F5F5F0'],
            ['nome' => 'Azul Marinho', 'hex' => '#1B2A4A'],
            ['nome' => 'Terracota', 'hex' => '#C85A32'],
        ];

        // Lista imagens dentro de storage/app/public/produtos
        $imagens = Storage::disk('public')->files('produtos');

        // Filtra apenas extensões válidas (opcional, evita .gitignore ou arquivos ocultos)
        $imagens = array_filter($imagens, fn ($file) => preg_match('/\.(jpg|jpeg|png|webp)$/i', $file));
        $cor = fake()->randomElement($cores);

        return [
            'produto_id' => Produto::factory(),
            'tamanho' => fake()->randomElement($tamanho),
            'nome_cor' => $cor['nome'],
            'hex_cor' => $cor['hex'],
            'imagem' =>  $imagens ? fake()->randomElement($imagens) : null,
            'stock' => fake()->numberBetween(0, 60),
        ];
    }
}
