<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tamanho extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'sistema',
        'disponivel',
    ];
    
    /**
     * Um tamanho está em muitas variantes do produto (1->N)
     */
    public function variantesProduto(): HasMany
    {
        return $this->hasMany(VarianteProduto::class);
    }
}
