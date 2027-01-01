<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemCarrinho extends Model
{
    protected $fillable = [
        'carrrinho_id',
        'variante_produto_id',
        'quantidade'
    ];

    /**
     * O produto pertence ao item do carrinho
     */
    public function produto()
    {
        return $this->belongsTo(Produto::class);
    }
}
