<?php

namespace App\Models;

use App\Exceptions\BookingException;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Booking extends Model
{
    public const STATUS_MENUNGGU_PEMBAYARAN = 'Menunggu pembayaran';
    public const STATUS_DIPROSES = 'Diproses';
    public const STATUS_BERJALAN = 'Berjalan';
    public const STATUS_SELESAI = 'Selesai';
    public const STATUS_DIBATALKAN = 'Dibatalkan';

    /** Batas waktu pembayaran setelah pesanan dibuat (jam). */
    public const BATAS_BAYAR_JAM = 24;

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

    /**
     * Pesanan yang masih "memegang" jadwal bus: bukan Dibatalkan dan,
     * bila masih Menunggu pembayaran, belum melewati batas bayar.
     */
    public function scopeAktif(Builder $query): Builder
    {
        return $query
            ->where('status', '!=', self::STATUS_DIBATALKAN)
            ->where(function (Builder $q) {
                $q->where('status', '!=', self::STATUS_MENUNGGU_PEMBAYARAN)
                    ->orWhere('batas_bayar', '>', now());
            });
    }

    /**
     * Periksa apakah bus sudah terpakai pada rentang tanggal (inklusif).
     * Mengembalikan true bila BENTROK. Bila $lock true, baris yang bentrok
     * dikunci (SELECT ... FOR UPDATE) dan wajib dipanggil di dalam transaksi.
     */
    public static function cekDoubleBooking(int $busId, string|Carbon $tglMulai, string|Carbon $tglSelesai, ?int $abaikanId = null, bool $lock = false): bool
    {
        $mulai = Carbon::parse($tglMulai)->toDateString();
        $selesai = Carbon::parse($tglSelesai)->toDateString();

        $query = static::query()
            ->aktif()
            ->where('bus_id', $busId)
            ->whereDate('tgl_mulai', '<=', $selesai)
            ->whereDate('tgl_selesai', '>=', $mulai)
            ->when($abaikanId, fn (Builder $q) => $q->where('id', '!=', $abaikanId));

        if ($lock) {
            $query->lockForUpdate();
        }

        return $query->exists();
    }

    /**
     * Total biaya = jumlah hari sewa (inklusif) x tarif harian bus.
     */
    public static function hitungTotalBiaya(Bus $bus, string|Carbon $tglMulai, string|Carbon $tglSelesai): float
    {
        return static::hitungJumlahHari($tglMulai, $tglSelesai) * (float) $bus->tarif_per_hari;
    }

    public static function hitungJumlahHari(string|Carbon $tglMulai, string|Carbon $tglSelesai): int
    {
        return (int) Carbon::parse($tglMulai)->startOfDay()->diffInDays(Carbon::parse($tglSelesai)->startOfDay()) + 1;
    }

    /**
     * Simpan pesanan baru secara atomik (anti double-booking).
     *
     * Baris bus dikunci lebih dulu (lockForUpdate) sehingga dua pelanggan yang
     * memesan bus yang sama bersamaan akan diproses berurutan: pemesan kedua
     * baru melakukan pengecekan setelah pesanan pertama tersimpan.
     *
     * @param  array{bus_id:int,tgl_mulai:string,tgl_selesai:string,tujuan:string,titik_jemput:string,jumlah_penumpang:int,catatan?:?string}  $data
     *
     * @throws BookingException
     */
    public static function insertBooking(User $user, array $data): self
    {
        return DB::transaction(function () use ($user, $data) {
            $bus = Bus::query()->whereKey($data['bus_id'])->lockForUpdate()->firstOrFail();

            if (! $bus->isTersedia()) {
                throw new BookingException('Bus ini sedang tidak tersedia (perawatan/nonaktif) dan tidak dapat dipesan.', 'bus_id');
            }

            if ((int) $data['jumlah_penumpang'] > $bus->kapasitas) {
                throw new BookingException("Jumlah penumpang melebihi kapasitas bus ({$bus->kapasitas} kursi).", 'jumlah_penumpang');
            }

            static::batalkanKedaluwarsa();

            if (static::cekDoubleBooking($bus->id, $data['tgl_mulai'], $data['tgl_selesai'], null, true)) {
                throw new BookingException('Bus tidak tersedia pada rentang tanggal tersebut, silakan pilih tanggal atau bus lain.', 'tgl_mulai');
            }

            $booking = static::create([
                'user_id' => $user->id,
                'bus_id' => $bus->id,
                'tgl_mulai' => $data['tgl_mulai'],
                'tgl_selesai' => $data['tgl_selesai'],
                'tujuan' => $data['tujuan'],
                'titik_jemput' => $data['titik_jemput'],
                'jumlah_penumpang' => $data['jumlah_penumpang'],
                'total_biaya' => static::hitungTotalBiaya($bus, $data['tgl_mulai'], $data['tgl_selesai']),
                'batas_bayar' => now()->addHours(self::BATAS_BAYAR_JAM),
                'status' => self::STATUS_MENUNGGU_PEMBAYARAN,
                'catatan' => $data['catatan'] ?? null,
            ]);

            $booking->update([
                'kode_booking' => sprintf('NF-%s-%03d', now()->format('Y'), $booking->id),
            ]);

            Payment::ensureForBooking($booking);

            return $booking;
        });
    }

    /**
     * Riwayat pesanan milik satu pelanggan (terbaru lebih dulu).
     *
     * @return Collection<int, self>
     */
    public static function getRiwayat(int $userId, ?string $status = null): Collection
    {
        static::batalkanKedaluwarsa();

        return static::query()
            ->with(['bus', 'payments'])
            ->where('user_id', $userId)
            ->when($status, fn (Builder $q) => $q->where('status', $status))
            ->latest('id')
            ->get();
    }

    /**
     * Batalkan otomatis pesanan Menunggu pembayaran yang melewati batas bayar
     * sehingga jadwal bus tersedia kembali.
     */
    public static function batalkanKedaluwarsa(): int
    {
        $ids = static::query()
            ->where('status', self::STATUS_MENUNGGU_PEMBAYARAN)
            ->where('batas_bayar', '<=', now())
            ->pluck('id');

        if ($ids->isEmpty()) {
            return 0;
        }

        Payment::query()
            ->whereIn('booking_id', $ids)
            ->where('status', Payment::STATUS_TERTUNDA)
            ->update(['status' => Payment::STATUS_KEDALUWARSA]);

        return static::query()->whereIn('id', $ids)->update(['status' => self::STATUS_DIBATALKAN]);
    }

    /**
     * Pelanggan hanya boleh membatalkan sendiri pesanan yang belum dibayar.
     */
    public function bisaDibatalkanPelanggan(): bool
    {
        return $this->status === self::STATUS_MENUNGGU_PEMBAYARAN;
    }

    public function batalkan(): void
    {
        $this->update(['status' => self::STATUS_DIBATALKAN]);

        $this->payments()
            ->where('status', Payment::STATUS_TERTUNDA)
            ->update(['status' => Payment::STATUS_GAGAL]);
    }

    public function jumlahHari(): int
    {
        return static::hitungJumlahHari($this->tgl_mulai, $this->tgl_selesai);
    }

    public function formattedTotal(): string
    {
        return 'Rp ' . number_format((float) $this->total_biaya, 0, ',', '.');
    }

    public function rentangTanggal(): string
    {
        if ($this->tgl_mulai->isSameDay($this->tgl_selesai)) {
            return $this->tgl_mulai->translatedFormat('d M Y');
        }

        return $this->tgl_mulai->translatedFormat('d M Y') . ' – ' . $this->tgl_selesai->translatedFormat('d M Y');
    }

    /**
     * Warna lencana status untuk tampilan (kelas Tailwind).
     */
    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_MENUNGGU_PEMBAYARAN => 'bg-status-amber-bg text-status-amber-text',
            self::STATUS_DIPROSES, self::STATUS_BERJALAN => 'bg-status-blue-bg text-status-blue-text',
            self::STATUS_SELESAI => 'bg-emerald-bg text-emerald-text',
            default => 'bg-light-error text-pure-white',
        };
    }

    public function latestPayment(): ?Payment
    {
        if ($this->relationLoaded('payments')) {
            return $this->payments->sortByDesc('id')->first();
        }

        return $this->payments()->latest('id')->first();
    }

    public function paidPayment(): ?Payment
    {
        if ($this->relationLoaded('payments')) {
            return $this->payments->where('status', Payment::STATUS_BERHASIL)->sortByDesc('id')->first();
        }

        return $this->payments()->where('status', Payment::STATUS_BERHASIL)->latest('id')->first();
    }

    public function isPaid(): bool
    {
        if (in_array($this->status, [self::STATUS_DIPROSES, self::STATUS_BERJALAN, self::STATUS_SELESAI], true)) {
            return true;
        }

        return $this->paidPayment() !== null;
    }

    public function invoiceNumber(): string
    {
        $parts = explode('-', (string) $this->kode_booking);
        if (count($parts) === 3) {
            return sprintf('INV/%s/%s/%s', $parts[0], $parts[1], $parts[2]);
        }

        return 'INV/NF/' . now()->format('Y') . '/' . str_pad((string) $this->id, 3, '0', STR_PAD_LEFT);
    }

    public function virtualAccountNumber(): string
    {
        return sprintf('8077 0812 %04d %04d', (int) $this->bus_id * 100 + ((int) $this->user_id % 100), (int) $this->id);
    }
}
