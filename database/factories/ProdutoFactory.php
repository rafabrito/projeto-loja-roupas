<?php

namespace Database\Factories;

use App\Models\Categoria;
use App\Models\Produto;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Produto>
 */
class ProdutoFactory extends Factory
{
    protected $model = Produto::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $adjetivos = ['Básica', 'Oversized', 'Slim Fit', 'Cropped', 'Alfaiataria', 'Moletom'];
        $tipos = ['Camiseta', 'Calça Jeans', 'Jaqueta', 'Vestido', 'Camisa Social', 'Bermuda'];
        $materiais = ['100% Algodão', 'Algodão Egípcio', 'Linho', 'Denim', 'Poliéster', 'Malha Canelada'];
        $genero = ['masculino', 'feminino', 'unissex', 'infantil'];

        // cria um nome aleatório a partir do tipo e adjetivo
        $nome = fake()->randomElement($tipos) . ' ' . fake()->randomElement($adjetivos);

        // cria um preco aleatório entre 49.9 e 499.90 com no máximo duas casas decimais
        $preco = fake()->randomFloat(2, 49.90, 499.90);

        return [
            'categoria_id' => Categoria::factory(),
            'nome_produto' => $nome,
            'slug' => Str::slug($nome) . '-' . fake()->unique()->numberBetween(100, 9999),
            'descricao' => fake()->sentence(12),
            'preco_base' => $preco,
            'genero' => fake()->randomElement($genero),
            'ativo' => true,
        ];
    }
}
