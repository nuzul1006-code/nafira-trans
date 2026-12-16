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

    public function formattedJumlah(): string
    {
        return 'Rp ' . number_format((float) $this->jumlah, 0, ',', '.');
    }

    public function formattedRefund(): string
    {
        return 'Rp ' . number_format((float) ($this->refund_jumlah ?? 0), 0, ',', '.');
    }

    public function isRefunded(): bool
    {
        return $this->refunded_at !== null && (float) $this->refund_jumlah > 0;
    }

    public function statusBadgeClass(): string
    {
        if ($this->isRefunded()) {
            return 'bg-light-error text-pure-white';
        }

        return match ($this->status) {
            self::STATUS_BERHASIL => 'bg-emerald-bg text-emerald-text',
            self::STATUS_TERTUNDA => 'bg-status-amber-bg text-status-amber-text',
            default => 'bg-light-error text-pure-white',
        };
    }

    public function statusLabel(): string
    {
        if ($this->isRefunded()) {
            return 'Refund Selesai';
        }

        return $this->status;
    }

    /**
     * Ambil pembayaran aktif (Tertunda/Berhasil) untuk suatu booking, atau buat baru bila belum ada.
     */
    public static function ensureForBooking(Booking $booking): self
    {
        $existing = $booking->payments()
            ->whereIn('status', [self::STATUS_BERHASIL, self::STATUS_TERTUNDA])
            ->latest('id')
            ->first();

        if ($existing) {
            return $existing;
        }

        $baseOrderId = 'ORD-' . ($booking->kode_booking ?: ('NF-' . $booking->id));
        $orderId = $baseOrderId;
        $attempt = 1;

        while (static::where('order_id', $orderId)->exists()) {
            $attempt++;
            $orderId = $baseOrderId . '-' . $attempt;
        }

        return static::create([
            'booking_id' => $booking->id,
            'order_id' => $orderId,
            'jumlah' => $booking->total_biaya,
            'metode' => 'Midtrans Snap',
            'status' => self::STATUS_TERTUNDA,
        ]);
    }
}
