<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Produto extends Model
{
    /** @use HasFactory<\Database\Factories\ProdutoFactory> */
    use HasFactory;

    protected $fillable = [
        'categoria_id',
        'nome_produto',
        'descricao',
        'preco_base',
        'genero',
        'ativo',
    ];

    /**
     * Relação categoria e produto (1->N)
     */
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    /**
     * Relação produto e variante do produto (1->N)
     */
    public function variantesProduto(): HasMany
    {
        return $this->hasMany(VarianteProduto::class);
    }

    /**
     * obtem apenas a primeira variante do produto
     */
    public function primeiraVariante(): HasOne
    {
        return $this->hasOne(VarianteProduto::class)->oldestOfMany();
    }
}