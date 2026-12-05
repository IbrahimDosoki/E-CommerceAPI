<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    //
    protected $fillable = [
        'name',
        'slug',
        'description',
        'is_active',
        'parent_id',
    ];

    // parent category 
    public function parent() : BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // child categories
    public function children() : HasMany
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    // is active children
    public function activeChildren() : HasMany
    {
        return $this->children()->where('is_active', true);
    }

    // is top level category
    public function isTopLevel() : bool
    {
        return is_null($this->parent_id);
    }
    
}
