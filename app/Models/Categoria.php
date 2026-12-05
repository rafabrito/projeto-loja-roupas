<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categoria extends Model
{
    /** @use HasFactory<\Database\Factories\CategoriaFactory> */
    use HasFactory;

    protected $fillable = [
        'nome_categoria',
        'imagem_categoria',
        'slug',
    ];

    /**
     * Relação categoria e produtos (1->N)
     */
    public function produtos(): HasMany 
    {
        return $this->hasMany(Produto::class);
    }
}
