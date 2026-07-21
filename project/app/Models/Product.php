<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'code',
        'price',
        'stock',
        'cat_id',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'cat_id');
    }

    public function getCategoryNameAttribute()
    {
        return $this->category ? $this->category->name : null;
    }

    public function getParentCategoryAttribute()
    {
        if ($this->category && $this->category->parent) {
            return $this->category->parent;
        }
        return null;
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }


}
