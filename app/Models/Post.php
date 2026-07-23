<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Post extends Model
{
    protected $fillable = [
        'title',
        'url',
        'publisher',
        'image',
        'content',
        'status',
    ];

    // Optional: Helper to get the full image URL in your views
    public function getImageUrlAttribute()
    {
        return $this->image ? asset('storage/' . $this->image) : asset('assets/images/placeholder.jpg');
    }
}
