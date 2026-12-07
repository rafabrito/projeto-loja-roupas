<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Cliente extends User
{
    /** @use HasFactory<\Database\Factories\ClienteFactory> */
    use HasFactory;

    protected $table = 'users';

    protected $fillable = [
        'user_id',    
        'nome',
        'sobrenome',
        'telefone',
        'data_nascimento',
        'ativo',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope('cliente', function (Builder $query) {
            $query->where('role', 'cliente');
        });
    }
}
