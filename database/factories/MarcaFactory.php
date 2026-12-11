<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Marca>
 */
class MarcaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $marcas = [
            'Aura Urbana',
            'Veste Leve',
            'Fio & Estilo',
            'Nômade Moda',
            'Essência Brasil',
            'Ponto Chic',
            'Bossa Nova Wear',
            'Trama Fina',
            'Vanguarda Closet',
            'Raiz Contemporânea',
            'Lótus Moda Praia',
            'Horizonte Streetwear'
        ];

        return [
            'nome' => $this->faker->unique()->randomElement($marcas),
        ];
    }
}
