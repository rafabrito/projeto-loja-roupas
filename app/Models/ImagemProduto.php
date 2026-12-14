<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ImagemProduto extends Model
{
    use HasFactory;

    protected $fillable = [
        'produto_id',
        'variante_produto_id',
        'url_imagem',
        'ordem',
    ];

    /**
     * imagem que pertence ao produto
     */
    public function produto()
    {
        return $this->belongsTo(Produto::class, 'produto_id');
    }

    /**
     * imagem que pertence a variante do produto
     */
    public function varianteProduto()
    {
        return $this->belongsTo(VarianteProduto::class, 'variante_produto_id');
    }
}
