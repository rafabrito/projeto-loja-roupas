<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProdutoColecao extends Model
{
    use HasFactory;

    protected $table = 'produto_colecoes';

    protected $fillable = [
        'produto_id',
        'colecao_id',
        'ordem_exibicao',
        'destaque',
    ];

    /**
     * A coleção pertence ao produto coleção
     */
    public function colecao(): BelongsTo
    {
        return $this->belongsTo(Colecao::class);
    }

    /**
     * O produto pertence ao produto coleção
     */
    public function produto(): BelongsTo
    {
        return $this->belongsTo(Produto::class);
    }
}
