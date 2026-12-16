<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Driver;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminDriverController extends Controller
{
    public function index(): View
    {
        $drivers = Driver::withCount('schedules')
            ->with(['schedules' => fn ($q) => $q->with('booking.bus')->latest('waktu_berangkat')->take(1)])
            ->orderBy('id')
            ->get();

        return view('admin.pengemudi.index', [
            'drivers' => $drivers,
        ]);
    }

    public function create(): View
    {
        return view('admin.pengemudi.form', [
            'driver' => new Driver(['status' => Driver::STATUS_AKTIF]),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedData($request);
        $driver = Driver::create($validated);

        return redirect()->route('admin.pengemudi.index')
            ->with('status', "Pengemudi {$driver->nama} berhasil ditambahkan.");
    }

    public function show(Driver $pengemudi): View
    {
        $pengemudi->load(['schedules' => fn ($q) => $q->with('booking.bus', 'booking.user')->latest('waktu_berangkat')]);

        return view('admin.pengemudi.show', [
            'driver' => $pengemudi,
        ]);
    }

    public function edit(Driver $pengemudi): View
    {
        return view('admin.pengemudi.form', [
            'driver' => $pengemudi,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Driver $pengemudi): RedirectResponse
    {
        $validated = $this->validatedData($request, $pengemudi->id);
        $pengemudi->update($validated);

        return redirect()->route('admin.pengemudi.index')
            ->with('status', "Data pengemudi {$pengemudi->nama} berhasil diperbarui.");
    }

    public function destroy(Driver $pengemudi): RedirectResponse
    {
        $hasActiveSchedule = $pengemudi->schedules()
            ->whereHas('booking', fn ($q) => $q->whereIn('status', [Booking::STATUS_DIPROSES, Booking::STATUS_BERJALAN]))
            ->exists();

        if ($hasActiveSchedule) {
            return back()->withErrors([
                'pengemudi' => "Pengemudi {$pengemudi->nama} masih bertugas pada jadwal trip aktif.",
            ]);
        }

        $nama = $pengemudi->nama;
        $pengemudi->delete();

        return redirect()->route('admin.pengemudi.index')
            ->with('status', "Data pengemudi {$nama} berhasil dihapus.");
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request, ?int $ignoreId = null): array
    {
        if ($request->has('no_sim')) {
            $request->merge(['no_sim' => strtoupper(trim((string) $request->input('no_sim')))]);
        }

        return $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'no_hp' => ['required', 'string', 'max:15'],
            'no_sim' => ['required', 'string', 'max:20', Rule::unique('drivers', 'no_sim')->ignore($ignoreId)],
            'status' => ['required', 'string', Rule::in([Driver::STATUS_AKTIF, Driver::STATUS_NONAKTIF])],
        ]);
    }
}
