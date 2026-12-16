<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Driver;
use App\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminScheduleController extends Controller
{
    public function index(): View
    {
        $schedules = Schedule::with(['booking.bus', 'booking.user', 'driver'])
            ->orderByDesc('waktu_berangkat')
            ->get();

        return view('admin.jadwal.index', [
            'schedules' => $schedules,
        ]);
    }

    public function create(Request $request): View
    {
        $bookings = Booking::with(['bus', 'user'])
            ->whereIn('status', [Booking::STATUS_DIPROSES, Booking::STATUS_BERJALAN])
            ->orderByDesc('id')
            ->get();

        $drivers = Driver::where('status', Driver::STATUS_AKTIF)->orderBy('nama')->get();
        $selectedBooking = $bookings->firstWhere('id', (int) $request->query('booking_id')) ?? $bookings->first();

        return view('admin.jadwal.form', [
            'schedule' => new Schedule(),
            'bookings' => $bookings,
            'drivers' => $drivers,
            'selectedBooking' => $selectedBooking,
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedData($request);

        if ($this->hasDriverConflict($validated['driver_id'], $validated['waktu_berangkat'], $validated['waktu_kembali'])) {
            return back()->withInput()->withErrors([
                'driver_id' => 'Pengemudi tersebut sudah memiliki penugasan jadwal yang bentrok pada rentang waktu ini.',
            ]);
        }

        $schedule = Schedule::create($validated);

        return redirect()->route('admin.jadwal.index')
            ->with('status', "Jadwal keberangkatan untuk pesanan {$schedule->booking?->kode_booking} berhasil disimpan.");
    }

    public function show(Schedule $jadwal): View
    {
        $jadwal->load(['booking.bus', 'booking.user', 'driver']);

        return view('admin.jadwal.show', [
            'schedule' => $jadwal,
        ]);
    }

    public function edit(Schedule $jadwal): View
    {
        $jadwal->load(['booking.bus', 'booking.user', 'driver']);

        $bookings = Booking::with(['bus', 'user'])
            ->where(function ($q) use ($jadwal) {
                $q->whereIn('status', [Booking::STATUS_DIPROSES, Booking::STATUS_BERJALAN])
                    ->orWhere('id', $jadwal->booking_id);
            })
            ->orderByDesc('id')
            ->get();

        $drivers = Driver::orderBy('nama')->get();

        return view('admin.jadwal.form', [
            'schedule' => $jadwal,
            'bookings' => $bookings,
            'drivers' => $drivers,
            'selectedBooking' => $jadwal->booking,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Schedule $jadwal): RedirectResponse
    {
        $validated = $this->validatedData($request);

        if ($this->hasDriverConflict($validated['driver_id'], $validated['waktu_berangkat'], $validated['waktu_kembali'], $jadwal->id)) {
            return back()->withInput()->withErrors([
                'driver_id' => 'Pengemudi tersebut sudah memiliki penugasan jadwal yang bentrok pada rentang waktu ini.',
            ]);
        }

        $jadwal->update($validated);

        return redirect()->route('admin.jadwal.index')
            ->with('status', 'Jadwal keberangkatan & penugasan pengemudi berhasil diperbarui.');
    }

    public function destroy(Schedule $jadwal): RedirectResponse
    {
        $jadwal->delete();

        return redirect()->route('admin.jadwal.index')
            ->with('status', 'Jadwal penugasan pengemudi berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request): array
    {
        $validated = $request->validate([
            'booking_id' => ['required', 'integer', 'exists:bookings,id'],
            'driver_id' => ['required', 'integer', 'exists:drivers,id'],
            'waktu_berangkat' => ['required', 'date'],
            'waktu_kembali' => ['required', 'date', 'after:waktu_berangkat'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ]);

        $validated['waktu_berangkat'] = Carbon::parse($validated['waktu_berangkat'])->toDateTimeString();
        $validated['waktu_kembali'] = Carbon::parse($validated['waktu_kembali'])->toDateTimeString();

        return $validated;
    }

    private function hasDriverConflict(int $driverId, string $start, string $end, ?int $ignoreId = null): bool
    {
        return Schedule::query()
            ->where('driver_id', $driverId)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->whereHas('booking', fn ($q) => $q->where('status', '!=', Booking::STATUS_DIBATALKAN))
            ->where('waktu_berangkat', '<', $end)
            ->where('waktu_kembali', '>', $start)
            ->exists();
    }
}
