<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class flight extends Model
{
    protected $fillable = [
        'flight_number',
        'airplane_id',
        'origin',
        'destination',
        'departure_time',
        'arrival_time',
        'base_price',
        'status',
    ];

    protected $casts = [
        'departure_time' => 'datetime',
        'arrival_time' => 'datetime',
    ];

    public function airplane(): BelongsTo
    {
        return $this->belongsTo(airplane::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(booking::class);
    }
}
