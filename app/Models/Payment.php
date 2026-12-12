<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    public const STATUS_TERTUNDA = 'Tertunda';
    public const STATUS_BERHASIL = 'Berhasil';
    public const STATUS_GAGAL = 'Gagal';
    public const STATUS_KEDALUWARSA = 'Kedaluwarsa';

    protected $fillable = [
        'booking_id',
        'order_id',
        'transaction_id',
        'jumlah',
        'metode',
        'status',
        'paid_at',
        'refund_jumlah',
        'refunded_at',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'decimal:2',
            'refund_jumlah' => 'decimal:2',
            'paid_at' => 'datetime',
            'refunded_at' => 'datetime',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
