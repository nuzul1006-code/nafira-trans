<?php

namespace App\Http\Controllers;

use App\Exceptions\BookingException;
use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Bus;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Form pemesanan armada (C05). Parameter bus, tgl_mulai, tgl_selesai
     * (dari katalog / kalender) mengisi nilai awal form.
     */
    public function create(Request $request): View
    {
        Booking::batalkanKedaluwarsa();

        $buses = Bus::query()->orderBy('id')->get();
        $selected = $buses->firstWhere('id', (int) $request->query('bus')) ?? $buses->first();

        $tglMulai = $this->validDate($request->query('tgl_mulai')) ?? now()->addDay()->toDateString();
        $tglSelesai = $this->validDate($request->query('tgl_selesai')) ?? $tglMulai;

        return view('pemesanan.create', [
            'buses' => $buses,
            'selectedBus' => $selected,
            'tglMulai' => $tglMulai,
            'tglSelesai' => $tglSelesai,
            'minDate' => now()->addDay()->toDateString(),
        ]);
    }

    /**
     * Simpan pesanan baru dengan validasi anti double-booking.
     */
    public function store(StoreBookingRequest $request): RedirectResponse
    {
        try {
            $booking = Booking::insertBooking($request->user(), $request->safe()->except('setuju'));
        } catch (BookingException $e) {
            return back()->withInput()->withErrors([$e->field => $e->getMessage()]);
        }

        return redirect()->route('pelanggan.pemesanan.show', $booking)
            ->with('status', "Pesanan {$booking->kode_booking} berhasil dibuat. Selesaikan pembayaran sebelum {$booking->batas_bayar->translatedFormat('d M Y H:i')} WIB.");
    }

    /**
     * Riwayat pemesanan pelanggan (C08).
     */
    public function index(Request $request): View
    {
        $filter = $request->query('status', 'all');
        $statusMap = [
            'waiting' => Booking::STATUS_MENUNGGU_PEMBAYARAN,
            'processing' => Booking::STATUS_DIPROSES,
            'running' => Booking::STATUS_BERJALAN,
            'done' => Booking::STATUS_SELESAI,
            'cancelled' => Booking::STATUS_DIBATALKAN,
        ];

        $bookings = Booking::getRiwayat($request->user()->id, $statusMap[$filter] ?? null);

        return view('pemesanan.index', [
            'bookings' => $bookings,
            'activeFilter' => array_key_exists($filter, $statusMap) ? $filter : 'all',
        ]);
    }

    /**
     * Ringkasan / detail satu pesanan milik pelanggan.
     */
    public function show(Request $request, Booking $booking): View
    {
        $this->authorizeOwner($request, $booking);
        Booking::batalkanKedaluwarsa();

        return view('pemesanan.show', [
            'booking' => $booking->fresh(['bus', 'payments', 'schedules.driver']),
        ]);
    }

    /**
     * Pembatalan mandiri: hanya untuk pesanan yang belum dibayar.
     */
    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        $this->authorizeOwner($request, $booking);

        if (! $booking->bisaDibatalkanPelanggan()) {
            return back()->withErrors([
                'booking' => 'Pesanan yang sudah dibayar atau diproses hanya dapat dibatalkan melalui pengajuan ke Admin.',
            ]);
        }

        $booking->batalkan();

        return redirect()->route('pelanggan.pemesanan.index')
            ->with('status', "Pesanan {$booking->kode_booking} dibatalkan dan jadwal bus kembali tersedia.");
    }

    /**
     * Cek ketersediaan bus pada rentang tanggal (dipakai form secara real-time).
     */
    public function availability(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'bus_id' => ['required', 'integer', 'exists:bus,id'],
            'tgl_mulai' => ['required', 'date_format:Y-m-d'],
            'tgl_selesai' => ['required', 'date_format:Y-m-d', 'after_or_equal:tgl_mulai'],
        ]);

        $bentrok = Booking::cekDoubleBooking($validated['bus_id'], $validated['tgl_mulai'], $validated['tgl_selesai']);

        return response()->json([
            'tersedia' => ! $bentrok,
            'jumlah_hari' => Booking::hitungJumlahHari($validated['tgl_mulai'], $validated['tgl_selesai']),
        ]);
    }

    private function authorizeOwner(Request $request, Booking $booking): void
    {
        abort_unless($booking->user_id === $request->user()->id, 403, 'Pesanan ini bukan milik Anda.');
    }

    private function validDate(mixed $value): ?string
    {
        if (! is_string($value) || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return null;
        }

        try {
            return Carbon::createFromFormat('Y-m-d', $value)->toDateString();
        } catch (\Throwable) {
            return null;
        }
    }
}
