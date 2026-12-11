<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cor extends Model
{
    use HasFactory;

    protected $table = 'cores';

    protected $fillable = [
        'nome',
        'codigo_hex',
    ];

    /**
     * Uma cor está em muitas variantes do produto (1->N)
     */
    public function variantesProduto(): HasMany
    {
        return $this->hasMany(VarianteProduto::class);
    }
}
