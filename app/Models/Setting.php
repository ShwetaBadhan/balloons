<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'logo',
        'favicon',
        'copyright_text',
        'phone',
        'email',
        'address',
        'facebook_url',
        'twitter_url',
        'instagram_url',
        'youtube_url',
        'pinterest_url',
        'linkedin_url',
    ];

    // Accessor for logo URL
    public function getLogoUrlAttribute()
    {
        return $this->logo 
            ? asset('storage/' . $this->logo) 
            : asset('assets/images/logo-placeholder.png');
    }

    // Accessor for favicon URL
    public function getFaviconUrlAttribute()
    {
        return $this->favicon 
            ? asset('storage/' . $this->favicon) 
            : asset('assets/images/favicon-placeholder.png');
    }
}