<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\IncidentReport;
use App\Models\LocationLog;
use App\Models\ShareLink;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CustomerSafetyController extends Controller
{
    public const INCIDENT_TYPES = [
        'Darurat Panic Button',
        'Kendala Mesin / Ban',
        'Masalah AC / Fasilitas Kabin',
        'Keterlambatan Penjemputan',
        'Kendala Rute / Lalu Lintas',
        'Darurat Medis Penumpang',
        'Lainnya',
    ];

    /**
     * Halaman Panic Button, Laporan Kejadian & Berbagi Lokasi GPS (C09).
     */
    public function index(Request $request): View
    {
        $user = Auth::user();

        $bookings = Booking::query()
            ->with(['bus', 'schedules.driver'])
            ->where('user_id', $user->id)
            ->where('status', '!=', Booking::STATUS_DIBATALKAN)
            ->latest('id')
            ->get();

        $selectedBookingId = (int) $request->query('booking', $bookings->first()?->id ?? 0);
        $selectedBooking = $bookings->firstWhere('id', $selectedBookingId) ?? $bookings->first();

        $incidents = IncidentReport::query()
            ->with(['booking.bus', 'handler'])
            ->where('user_id', $user->id)
            ->latest('id')
            ->get();

        $shareLinks = ShareLink::query()
            ->with('booking.bus')
            ->whereHas('booking', fn ($q) => $q->where('user_id', $user->id))
            ->where('expires_at', '>', now())
            ->latest('id')
            ->get();

        $recentLocations = LocationLog::query()
            ->with('booking.bus')
            ->whereHas('booking', fn ($q) => $q->where('user_id', $user->id))
            ->latest('recorded_at')
            ->limit(8)
            ->get();

        return view('pelanggan.darurat', [
            'bookings' => $bookings,
            'selectedBooking' => $selectedBooking,
            'incidents' => $incidents,
            'shareLinks' => $shareLinks,
            'recentLocations' => $recentLocations,
            'incidentTypes' => self::INCIDENT_TYPES,
        ]);
    }

    /**
     * Simpan laporan kejadian atau sinyal darurat Panic Button dari pelanggan.
     */
    public function storeIncident(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'booking_id' => ['required', 'integer', 'exists:bookings,id'],
            'jenis' => ['required', 'string', 'max:100'],
            'is_panic' => ['nullable', 'boolean'],
            'deskripsi' => ['required', 'string', 'max:1000'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'akurasi_m' => ['nullable', 'numeric', 'min:0', 'max:100000'],
            'foto_file' => ['nullable', 'image', 'max:4096'],
        ]);

        $booking = Booking::findOrFail($validated['booking_id']);
        abort_if($booking->user_id !== $user->id, 403, 'Anda tidak berwenang melapor untuk pesanan ini.');

        $fotoPath = null;
        if ($request->hasFile('foto_file')) {
            $stored = $request->file('foto_file')->store('kejadian', 'public');
            $fotoPath = '/storage/' . $stored;
        }

        $isPanic = (bool) ($validated['is_panic'] ?? false);

        $incident = IncidentReport::create([
            'booking_id' => $booking->id,
            'user_id' => $user->id,
            'jenis' => $validated['jenis'],
            'is_panic' => $isPanic,
            'deskripsi' => $validated['deskripsi'],
            'foto' => $fotoPath,
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'akurasi_m' => $validated['akurasi_m'] ?? null,
            'status' => IncidentReport::STATUS_DIKIRIM,
        ]);

        if (isset($validated['latitude'], $validated['longitude'])) {
            LocationLog::create([
                'booking_id' => $booking->id,
                'user_id' => $user->id,
                'latitude' => $validated['latitude'],
                'longitude' => $validated['longitude'],
                'akurasi_m' => $validated['akurasi_m'] ?? null,
                'recorded_at' => now(),
            ]);
        }

        $label = $isPanic
            ? 'Sinyal DARURAT (LPR-' . str_pad((string) $incident->id, 3, '0', STR_PAD_LEFT) . ') telah dikirim ke Admin & Tim Operasional!'
            : 'Laporan kejadian LPR-' . str_pad((string) $incident->id, 3, '0', STR_PAD_LEFT) . ' berhasil dikirim.';

        return redirect()
            ->route('pelanggan.darurat.index', ['booking' => $booking->id])
            ->with('status', $label);
    }

    /**
     * Rekam koordinat GPS terkini pelanggan/perjalanan.
     */
    public function storeLocation(Request $request): RedirectResponse|JsonResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'booking_id' => ['required', 'integer', 'exists:bookings,id'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'akurasi_m' => ['nullable', 'numeric', 'min:0', 'max:100000'],
            'kecepatan' => ['nullable', 'numeric', 'min:0', 'max:300'],
        ]);

        $booking = Booking::findOrFail($validated['booking_id']);
        abort_if($booking->user_id !== $user->id, 403, 'Anda tidak berwenang memperbarui lokasi pesanan ini.');

        $log = LocationLog::create([
            'booking_id' => $booking->id,
            'user_id' => $user->id,
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'akurasi_m' => $validated['akurasi_m'] ?? null,
            'kecepatan' => $validated['kecepatan'] ?? null,
            'recorded_at' => now(),
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Lokasi GPS berhasil direkam.',
                'log' => $log,
            ], 201);
        }

        return redirect()
            ->route('pelanggan.darurat.index', ['booking' => $booking->id])
            ->with('status', 'Titik lokasi GPS perjalanan berhasil diperbarui.');
    }

    /**
     * Buat tautan berbagi lokasi GPS publik berbatas waktu.
     */
    public function createShareLink(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'booking_id' => ['required', 'integer', 'exists:bookings,id'],
            'durasi_jam' => ['nullable', 'integer', 'min:1', 'max:72'],
        ]);

        $booking = Booking::findOrFail($validated['booking_id']);
        abort_if($booking->user_id !== $user->id, 403, 'Anda tidak berwenang membuat tautan untuk pesanan ini.');

        $hours = (int) ($validated['durasi_jam'] ?? 24);

        ShareLink::create([
            'booking_id' => $booking->id,
            'token' => Str::random(48),
            'expires_at' => now()->addHours($hours),
        ]);

        return redirect()
            ->route('pelanggan.darurat.index', ['booking' => $booking->id])
            ->with('status', "Tautan berbagi lokasi GPS aktif selama {$hours} jam berhasil dibuat.");
    }

    /**
     * Nonaktifkan / cabut tautan berbagi lokasi GPS.
     */
    public function revokeShareLink(ShareLink $shareLink): RedirectResponse
    {
        $shareLink->loadMissing('booking');
        abort_if($shareLink->booking?->user_id !== Auth::id(), 403, 'Anda tidak berwenang mencabut tautan ini.');

        $bookingId = $shareLink->booking_id;
        $shareLink->delete();

        return redirect()
            ->route('pelanggan.darurat.index', ['booking' => $bookingId])
            ->with('status', 'Tautan berbagi lokasi GPS telah dinonaktifkan.');
    }
}
