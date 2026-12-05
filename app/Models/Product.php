<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;
    // fillable attributes 
    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'sku',
        'is_active',
    ];

    // is stock available
    public function inStock()
    {
        return $this->stock > 0;
    }

    // Global scope for active product 
    protected static function booted()
    {
        static::addGlobalScope('active', function ($query) {
            $query->where('is_active', true);
        });
    }

    public function scopePriceBetween($query, $min, $max)
    {
        return $query->whereBetween('price', [$min, $max]);
    }

    // Accessor for formatted name
    public function getFormattedNameAttribute()
    {
        return ucwords($this->name);
    }

    // Many to many relationship with Category
    public function categories() : BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'category_product');
    }
}