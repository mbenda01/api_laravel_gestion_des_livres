<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Livre extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'auteur',
        'genre',
        'image',
        'prix',
        'stock',
        'disponible',
    ];

    protected $casts = [
        'prix' => 'float',
        'disponible' => 'boolean',
    ];
}
