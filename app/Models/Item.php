<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Item extends Model
{
    protected $fillable = [
        'name',
        'description',
    ];
     protected function name(): Attribute
    {
        return Attribute::make(
            // Opcional: como obter o valor (get)
            get: fn ($value) => $value,

            // Essencial: como definir o valor (set)
            set: fn ($value) => strtoupper($value)
        );
    }
}
