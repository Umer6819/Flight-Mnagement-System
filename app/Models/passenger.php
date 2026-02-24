<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class passenger extends Model
{
    protected $fillable = [
        'user_id',
        'booking_id',
        'name',
        'passport_number',
        'seat_label',
        'seat_class',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(booking::class);
    }
}
