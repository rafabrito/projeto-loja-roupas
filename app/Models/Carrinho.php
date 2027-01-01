<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Carrinho extends Model
{
    protected $fillable = ['cliente_id'];

    /**
     * O carrinho tem muitos itens associados a ele
     */
    public function item(): HasMany
    {
        return $this->hasMany(ItemCarrinho::class);
    }
}
