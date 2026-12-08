<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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

    /**
     * Format daily rental rate in Indonesian Rupiah.
     */
    public function formattedTarif(): string
    {
        return 'Rp ' . number_format((float) $this->tarif_per_hari, 0, ',', '.');
    }

    /**
     * Determine whether the bus is currently available.
     */
    public function isTersedia(): bool
    {
        return $this->status === self::STATUS_TERSEDIA;
    }
}
