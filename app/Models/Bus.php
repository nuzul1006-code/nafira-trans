<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bus extends Model
{
    protected $table = 'bus';

    public const STATUS_TERSEDIA = 'Tersedia';
    public const STATUS_TIDAK_TERSEDIA = 'Tidak tersedia';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nama_bus',
        'kategori',
        'label_kategori',
        'plat_nomor',
        'kapasitas',
        'label_kapasitas',
        'deskripsi',
        'fasilitas',
        'sasis',
        'tahun_rilis',
        'konfigurasi_kursi',
        'tarif_per_hari',
        'foto',
        'status',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'kapasitas' => 'integer',
            'tarif_per_hari' => 'decimal:2',
        ];
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Get booked date strings (YYYY-MM-DD) for this bus within the given month.
     *
     * @return list<string>
     */
    public function bookedDatesInMonth(int $year, int $month): array
    {
        $monthStart = Carbon::create($year, $month, 1)->startOfDay();
        $monthEnd = $monthStart->copy()->endOfMonth();

        $bookings = $this->bookings()
            ->where('status', '!=', Booking::STATUS_DIBATALKAN)
            ->whereDate('tgl_mulai', '<=', $monthEnd->toDateString())
            ->whereDate('tgl_selesai', '>=', $monthStart->toDateString())
            ->get(['tgl_mulai', 'tgl_selesai']);

        $dates = [];

        foreach ($bookings as $booking) {
            $cursor = $booking->tgl_mulai->copy()->max($monthStart);
            $limit = $booking->tgl_selesai->copy()->min($monthEnd);

            while ($cursor->lte($limit)) {
                $dates[$cursor->toDateString()] = true;
                $cursor->addDay();
            }
        }

        return array_keys($dates);
    }

    /**
     * Format daily rental rate in Indonesian Rupiah.
     */
    public function formattedTarif(): string
    {
        return 'Rp ' . number_format((float) $this->tarif_per_hari, 0, ',', '.');
    }

    /**
     * Split comma-separated facilities into trimmed list.
     *
     * @return list<string>
     */
    public function facilityList(): array
    {
        if (! $this->fasilitas) {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $this->fasilitas))));
    }

    /**
     * Determine whether the bus is currently available.
     */
    public function isTersedia(): bool
    {
        return $this->status === self::STATUS_TERSEDIA;
    }
}
