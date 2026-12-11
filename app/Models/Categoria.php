<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categoria extends Model
{
    /** @use HasFactory<\Database\Factories\CategoriaFactory> */
    use HasFactory;

    protected $fillable = [
        'categoria_pai_id',
        'nome',
        'imagem_categoria',
        'descricao',
        'ativo',
    ];

    /**
     * Produtos que pertencem a categoria (N:N)
     */
    public function produtos(): BelongsToMany
    {
        return $this->belongSToMany(Produto::class, 'produto_categoria');
    }

    /**
     * Relação categoria e categoria (1->N)
     */
    public function categoria_pai(): BelongsTo 
    {
        return $this->belongsTo(Categoria::class, 'categoria_pai_id');
    }

    /**
     * Relação categoria e subcategoria (1->N)
     */
    public function categoria_filho(): HasMany 
    {
        return $this->hasMany(Categoria::class, 'categoria_pai_id');
    }

    /**
     *  Carrega as subcategorias de forma recursiva em vários níveis
     * */
    public function categoria_filho_recursivo(): HasMany 
    {
        return $this->categoria_filho()->with('categoria_filho_recursivo');
    }
}
