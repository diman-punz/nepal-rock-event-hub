<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Venue extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'city',
        'location',
        'capacity',
        'latitude',
        'longitude',
        'phone',
        'email',
    ];

    protected $casts = [
        'capacity' => 'integer',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public function events()
    {
        return $this->hasMany(Event::class);
    }
}
