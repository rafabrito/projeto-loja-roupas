<?php

namespace Database\Factories;

use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Categoria>
 */
class CategoriaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {   
        $categorias = [
            'Camisetas', 'Vestidos', 'Calças Jeans', 'Jaquetas',
            'Moletons', 'Camisas', 'Saias', 'Moda Fitness',
            'Acessórios', 'Calçados', 'Blazers', 'Shorts',
            'Tricôs', 'Moda Praia', 'Pijamas', 'Bolsas'
        ];
        // Lista imagens dentro de storage/app/public/categorias
        $imagens = Storage::disk('public')->files('categorias');

        $nome = $this->faker->unique()->randomElement($categorias);

        // Filtra apenas extensões válidas (opcional, evita .gitignore ou arquivos ocultos)
        $imagens = array_filter($imagens, fn ($file) => preg_match('/\.(jpg|jpeg|png|webp)$/i', $file));

        return [
            'nome_categoria' => $nome,
            'imagem_categoria' =>  $imagens ? fake()->randomElement($imagens) : null,
            'slug' => Str::slug($nome),
            'ativo' => true,
        ];
    }
}
