<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Http\Controllers\CustomerSafetyController;
use App\Models\Booking;
use App\Models\Bus;
use App\Models\IncidentReport;
use App\Models\LocationLog;
use App\Models\Schedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KaryawanPortalController extends Controller
{
    /**
     * K01 — Dashboard Operasional Karyawan.
     */
    public function dashboard(): View
    {
        Booking::batalkanKedaluwarsa();

        $activeTripsCount = Booking::whereIn('status', [Booking::STATUS_DIPROSES, Booking::STATUS_BERJALAN])->count();
        $runningTripsCount = Booking::where('status', Booking::STATUS_BERJALAN)->count();
        $readyBusesCount = Bus::where('status', Bus::STATUS_TERSEDIA)->count();
        $totalBusesCount = Bus::count();

        $upcomingSchedules = Schedule::query()
            ->with(['booking.bus', 'booking.user', 'driver'])
            ->whereHas('booking', fn ($q) => $q->whereIn('status', [Booking::STATUS_DIPROSES, Booking::STATUS_BERJALAN]))
            ->orderBy('waktu_berangkat')
            ->limit(6)
            ->get();

        $activeIncidents = IncidentReport::query()
            ->with(['booking.bus', 'reporter'])
            ->where('status', '!=', IncidentReport::STATUS_SELESAI)
            ->orderByDesc('is_panic')
            ->latest('id')
            ->limit(6)
            ->get();

        return view('karyawan.dashboard', [
            'activeTripsCount' => $activeTripsCount,
            'runningTripsCount' => $runningTripsCount,
            'readyBusesCount' => $readyBusesCount,
            'totalBusesCount' => $totalBusesCount,
            'upcomingSchedules' => $upcomingSchedules,
            'activeIncidents' => $activeIncidents,
        ]);
    }

    /**
     * K02 — Daftar Pemesanan Operasional (Read-only + filter).
     */
    public function pemesanan(Request $request): View
    {
        Booking::batalkanKedaluwarsa();

        $status = (string) $request->query('status', 'all');
        $search = trim((string) $request->query('q', ''));

        $bookings = Booking::query()
            ->with(['bus', 'user', 'schedules.driver', 'payments'])
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($inner) use ($search) {
                    $inner->where('kode_booking', 'like', "%{$search}%")
                        ->orWhere('tujuan', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest('id')
            ->get();

        return view('karyawan.pemesanan', [
            'bookings' => $bookings,
            'activeStatus' => $status,
            'search' => $search,
        ]);
    }

    /**
     * K03 — Jadwal Keberangkatan & Update Lapangan Karyawan.
     */
    public function jadwal(Request $request): View
    {
        $status = (string) $request->query('status', 'active');

        $schedules = Schedule::query()
            ->with(['booking.bus', 'booking.user', 'booking.locationLogs' => fn ($q) => $q->latest('recorded_at')->limit(1), 'driver'])
            ->when($status === 'active', function ($q) {
                $q->whereHas('booking', fn ($b) => $b->whereIn('status', [Booking::STATUS_DIPROSES, Booking::STATUS_BERJALAN]));
            })
            ->when($status === 'done', function ($q) {
                $q->whereHas('booking', fn ($b) => $b->where('status', Booking::STATUS_SELESAI));
            })
            ->orderBy('waktu_berangkat')
            ->get();

        return view('karyawan.jadwal', [
            'schedules' => $schedules,
            'activeFilter' => $status,
        ]);
    }

    /**
     * Karyawan memperbarui status operasional trip (Diproses -> Berjalan -> Selesai).
     */
    public function updateTripStatus(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in([Booking::STATUS_BERJALAN, Booking::STATUS_SELESAI])],
        ]);

        if (! in_array($booking->status, [Booking::STATUS_DIPROSES, Booking::STATUS_BERJALAN], true)) {
            return back()->withErrors([
                'status' => 'Status hanya dapat diubah untuk pesanan yang sudah lunas (Diproses/Berjalan).',
            ]);
        }

        $booking->update(['status' => $validated['status']]);

        return back()->with('status', "Status perjalanan {$booking->kode_booking} diperbarui menjadi {$validated['status']}.");
    }

    /**
     * Karyawan mencatat titik lokasi GPS armada di lapangan.
     */
    public function logLocation(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'kecepatan' => ['nullable', 'numeric', 'min:0', 'max:200'],
        ]);

        LocationLog::create([
            'booking_id' => $booking->id,
            'user_id' => Auth::id(),
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'kecepatan' => $validated['kecepatan'] ?? null,
            'recorded_at' => now(),
        ]);

        return back()->with('status', "Koordinat GPS armada {$booking->kode_booking} berhasil direkam.");
    }

    /**
     * K04 — Laporan Kejadian & Tanggap Darurat Karyawan.
     */
    public function kejadian(Request $request): View
    {
        $status = (string) $request->query('status', 'all');

        $incidents = IncidentReport::query()
            ->with(['booking.bus', 'reporter', 'handler'])
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->orderByDesc('is_panic')
            ->latest('id')
            ->get();

        $activeBookings = Booking::query()
            ->with('bus')
            ->whereIn('status', [Booking::STATUS_DIPROSES, Booking::STATUS_BERJALAN])
            ->latest('id')
            ->get();

        return view('karyawan.kejadian', [
            'incidents' => $incidents,
            'activeBookings' => $activeBookings,
            'activeStatus' => $status,
            'incidentTypes' => CustomerSafetyController::INCIDENT_TYPES,
        ]);
    }

    /**
     * Karyawan membuat laporan kendala / darurat lapangan.
     */
    public function storeKejadian(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'booking_id' => ['required', 'integer', 'exists:bookings,id'],
            'jenis' => ['required', 'string', 'max:100'],
            'is_panic' => ['nullable', 'boolean'],
            'deskripsi' => ['required', 'string', 'max:1000'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        $incident = IncidentReport::create([
            'booking_id' => $validated['booking_id'],
            'user_id' => Auth::id(),
            'jenis' => $validated['jenis'],
            'is_panic' => (bool) ($validated['is_panic'] ?? false),
            'deskripsi' => $validated['deskripsi'],
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'status' => IncidentReport::STATUS_DIKIRIM,
        ]);

        return back()->with('status', 'Laporan lapangan LPR-' . str_pad((string) $incident->id, 3, '0', STR_PAD_LEFT) . ' berhasil dicatat.');
    }

    /**
     * Karyawan memperbarui status penanganan laporan kejadian.
     */
    public function updateKejadianStatus(Request $request, IncidentReport $kejadian): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in([
                IncidentReport::STATUS_DIKIRIM,
                IncidentReport::STATUS_DITANGANI,
                IncidentReport::STATUS_SELESAI,
            ])],
        ]);

        $payload = [
            'status' => $validated['status'],
            'handled_by' => Auth::id(),
        ];

        if ($validated['status'] === IncidentReport::STATUS_DITANGANI && ! $kejadian->responded_at) {
            $payload['responded_at'] = now();
        }
        if ($validated['status'] === IncidentReport::STATUS_SELESAI) {
            $payload['responded_at'] = $kejadian->responded_at ?? now();
            $payload['resolved_at'] = now();
        }

        $kejadian->update($payload);

        return back()->with('status', 'Status laporan LPR-' . str_pad((string) $kejadian->id, 3, '0', STR_PAD_LEFT) . ' diperbarui menjadi ' . $validated['status'] . '.');
    }
}
