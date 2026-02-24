<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class airplane extends Model
{
    protected $fillable = [
        'model',
        'tail_number',
        'seat_map',
    ];

    protected $casts = [
        'seat_map' => 'array',
    ];

    public function flights(): HasMany
    {
        return $this->hasMany(flight::class);
    }
}
