<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
    ];

    // Ek category ke andar multiple properties ho sakti hain
    public function properties()
    {
        return $this->hasMany(Property::class);
    }
}
