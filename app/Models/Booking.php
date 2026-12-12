<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    public const STATUS_MENUNGGU_PEMBAYARAN = 'Menunggu pembayaran';
    public const STATUS_DIPROSES = 'Diproses';
    public const STATUS_BERJALAN = 'Berjalan';
    public const STATUS_SELESAI = 'Selesai';
    public const STATUS_DIBATALKAN = 'Dibatalkan';

    protected $fillable = [
        'kode_booking',
        'user_id',
        'bus_id',
        'tgl_mulai',
        'tgl_selesai',
        'tujuan',
        'titik_jemput',
        'jumlah_penumpang',
        'total_biaya',
        'batas_bayar',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tgl_mulai' => 'date',
            'tgl_selesai' => 'date',
            'jumlah_penumpang' => 'integer',
            'total_biaya' => 'decimal:2',
            'batas_bayar' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function bus(): BelongsTo
    {
        return $this->belongsTo(Bus::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function incidentReports(): HasMany
    {
        return $this->hasMany(IncidentReport::class);
    }

    public function locationLogs(): HasMany
    {
        return $this->hasMany(LocationLog::class);
    }

    public function shareLinks(): HasMany
    {
        return $this->hasMany(ShareLink::class);
    }
}
