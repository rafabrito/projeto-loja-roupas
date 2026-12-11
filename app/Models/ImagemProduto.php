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
        'url',
        'ordem',
    ];
}
