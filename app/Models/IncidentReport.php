<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IncidentReport extends Model
{
    public const STATUS_DIKIRIM = 'Dikirim';
    public const STATUS_DITANGANI = 'Sedang ditangani';
    public const STATUS_SELESAI = 'Selesai';

    protected $fillable = [
        'booking_id',
        'user_id',
        'jenis',
        'is_panic',
        'deskripsi',
        'foto',
        'latitude',
        'longitude',
        'akurasi_m',
        'status',
        'handled_by',
        'responded_at',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'is_panic' => 'boolean',
            'latitude' => 'decimal:8',
            'longitude' => 'decimal:8',
            'akurasi_m' => 'float',
            'responded_at' => 'datetime',
            'resolved_at' => 'datetime',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }
}
