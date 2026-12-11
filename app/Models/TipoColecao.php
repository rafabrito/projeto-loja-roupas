<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipoColecao extends Model
{
    use HasFactory;

    protected $table = 'tipo_colecoes';

    protected $fillable = [
        'nome'
    ];

    /**
     * O tipo de coleção e suas várias coleções (1:N)
     */
    public function colecoes(): HasMany
    {
        return $this->hasMany(Colecao::class);
    }
}
