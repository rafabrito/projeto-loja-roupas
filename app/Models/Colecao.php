<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Colecao extends Model
{
    use HasFactory;

    protected $table = 'colecoes';

    protected $fillable = [
        'tipo_colecao_id',
        'nome',
        'data_inicio',
        'data_fim',
        'ativo',
    ];

    /**
     * A coleção pertence a um tipo de coleção
     */
    public function tipoColecao(): BelongsTo
    {
        return $this->belongsTo(TipoColecao::class);
    }

    /**
     * A coleção tem muitos coleções de produto
     */
    public function produtoColecao(): HasMany
    {
        return $this->hasMany(ProdutoColecao::class);
    }
}
