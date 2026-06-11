<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Artist extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'bio',
        'genre',
        'profile_image',
        'website',
        'social_media',
        'follower_count',
    ];

    protected $casts = [
        'follower_count' => 'integer',
        'social_media' => 'array',
    ];

    public function events()
    {
        return $this->belongsToMany(Event::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
