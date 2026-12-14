<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Produto extends Model
{
    /** @use HasFactory<\Database\Factories\ProdutoFactory> */
    use HasFactory;

    protected $fillable = [
        'marca_id',
        'nome',
        'descricao',
        'preco_base',
        // 'genero',
        'ativo',
    ];

    /**
     * Um produto pertence a uma marca (N->N)
     */
    public function marca(): BelongsTo
    {
        return $this->belongsTo(Marca::class);
    }

    /**
     * categorias associadas a um produto (N->N)
     */
    public function categorias(): BelongsToMany
    {
        return $this->belongsToMany(Categoria::class, 'produto_categoria');
    }

    /**
     * Um produto com muitas variante do produto (1->N)
     */
    public function variantesProduto(): HasMany
    {
        return $this->hasMany(VarianteProduto::class);
    }

    /**
     * Obtem apenas a primeira variante do produto
     */
    public function primeiraVariante(): HasOne
    {
        return $this->hasOne(VarianteProduto::class)->oldestOfMany();
    }

    /**
     * o produto tem várias imagens
     */
    public function imagemProduto(): HasMany
    {
        return $this->hasMany(ImagemProduto::class, 'produto_id');
    }

    /**
     * O produto tem muitos coleções de produto
     */
    public function produtoColecao(): HasMany
    {
        return $this->hasMany(ProdutoColecao::class);
    }
}