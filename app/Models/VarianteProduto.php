<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VarianteProduto extends Model
{
    /** @use HasFactory<\Database\Factories\VarianteProdutoFactory> */
    use HasFactory;

    protected $fillable = [
        'produto_id',
        'cor_id',
        'tamanho_id',
        'sku',
        'preco',
        'peso',
        'ativo',
    ];

    /**
     * Um produto pertence a uma variante (1->N)
     */
    public function produto(): BelongsTo
    {
        return $this->belongsTo(Produto::class);
    }

    /**
     * Uma cor pertence a uma variante (1->N)
     */
    public function cor(): BelongsTo
    {
        return $this->belongsTo(Cor::class);
    }

    /**
     * Uma tamanho pertence a uma variante (1->N)
     */
    public function tamanho(): BelongsTo
    {
        return $this->belongsTo(Tamanho::class);
    }

    /**
     * a variedade de produto tem várias imagens
     */
    public function imagemProduto(): HasMany
    {
        return $this->hasMany(ImagemProduto::class, 'variante_produto_id');
    }

}
