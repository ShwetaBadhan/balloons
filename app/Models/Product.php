<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
   protected $fillable = [
    'category_id',
    'name',
    'brand',
    'price',
    'description',
    'image',
    'badge',
    'badge_text',
    'is_featured',
    'status'
];

    protected $casts = [
        'price' => 'decimal:2',
        'is_featured' => 'boolean'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }
}
