<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VarianteProduto extends Model
{
    /** @use HasFactory<\Database\Factories\VarianteProdutoFactory> */
    use HasFactory;

    protected $fillable = [
        'produto_id',
        'sku',
        'tamanho',
        'nome_cor',
        'hex_cor',
        'imagem',
        'preco',
        'stock',
    ];

    /**
     * Relação Produto e Variante do Produto (1->N)
     */
    public function produto(): BelongsTo
    {
        return $this->belongsTo(Produto::class);
    }

}
