<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'title',
        'description',
        'price',
        'location',
        'bedrooms',
        'bathrooms',
        'area',
        'type',
        'status',
    ];

    // Category ke sath relationship (One-to-Many Inverse)
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Property Images ke sath relationship (One-to-Many)
    public function images()
    {
        return $this->hasMany(PropertyImage::class);
    }
    public function primaryImage()
    {
        return $this->hasOne(PropertyImage::class)->where('is_primary', true);
    }
}
