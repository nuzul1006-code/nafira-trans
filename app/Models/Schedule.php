<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Schedule extends Model
{
    protected $fillable = [
        'booking_id',
        'driver_id',
        'waktu_berangkat',
        'waktu_kembali',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'waktu_berangkat' => 'datetime',
            'waktu_kembali' => 'datetime',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }
}
