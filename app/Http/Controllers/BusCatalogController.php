<?php

namespace App\Http\Controllers;

use App\Models\Bus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BusCatalogController extends Controller
{
    /**
     * Display the full Nafira Trans fleet catalog (G02).
     */
    public function index(Request $request): View
    {
        $kategori = $request->query('kategori', 'all');
        $search = trim((string) $request->query('q', ''));

        $allBuses = Bus::query()->orderBy('id')->get();

        $buses = Bus::query()
            ->when($kategori === 'big', fn ($q) => $q->whereIn('kategori', ['big-luxury', 'big-exec']))
            ->when(in_array($kategori, ['big-luxury', 'big-exec', 'medium', 'elf'], true), fn ($q) => $q->where('kategori', $kategori))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($inner) use ($search) {
                    $inner->where('nama_bus', 'like', '%' . $search . '%')
                        ->orWhere('label_kapasitas', 'like', '%' . $search . '%')
                        ->orWhere('fasilitas', 'like', '%' . $search . '%')
                        ->orWhere('plat_nomor', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('id')
            ->get();

        $counts = [
            'all' => $allBuses->count(),
            'big' => $allBuses->whereIn('kategori', ['big-luxury', 'big-exec'])->count(),
            'medium' => $allBuses->where('kategori', 'medium')->count(),
            'elf' => $allBuses->where('kategori', 'elf')->count(),
        ];

        return view('armada.index', [
            'buses' => $buses,
            'counts' => $counts,
            'activeKategori' => $kategori,
            'search' => $search,
        ]);
    }

    /**
     * Display detailed specifications for a single bus unit (G03).
     */
    public function show(Bus $bus): View
    {
        $upcomingBookedDates = $bus->bookedDatesInMonth((int) now()->year, (int) now()->month);

        $gallery = array_values(array_filter([
            $bus->foto,
            'https://lh3.googleusercontent.com/aida/ALJJyrDHYhB1gUzx6wu2vfrVKFQnOHvnmUGvrU1o4wvGnEyslRyf4agqQFi4m7sCeToMlxIIio_kJwCwr5jrhlUvtR-dZ2NkGWpWzCs6cAYnBYmTNyfmUzlj1ziPR8DVGVqBOipAAgTrpJBQPtTV10Lwj9Jd1xOYS63qRKsBWRWCIega1GqDXT82u0SWj_Juzjhs4HWuqZBkUKciKeFvW8pI0Bp_IJSBc6wzto8amUwoeHGFO3zi0de3id22-et32Q',
            'https://lh3.googleusercontent.com/aida/ALJJyrDIvRwkYNK-mrIEZbIhO1XFJRccRahug5Teq3LaVx-ojTR87G-L3jikHvSbfiwWNSz1ZCWPVb2zCDHuhRSIXa4kgIJHKSzWMlNEGsEq1XJsG9T2JkGj2D8zJV4T3ND-tqOHRQZM39P5jJVhalwNpbr-0LptQCHCjJEWXvrXWs--WawoTYzbFRLuVf8o3rzKQMrr7qIr-U5HwR2boady3Vk90mDaCxaGPDo6KMIHO21L5uKB-0tKKVQxMlkD',
            'https://lh3.googleusercontent.com/aida/ALJJyrBZOKhivRS_h1tAIfCJW0P8Mb6EEwlgieT0ocevZVd7g98LQzein_ortU2rZvOsTOXuhzU6o_4sP-ucCZ4E60F-4vsye9uxS7ImOV4MObpKZvSya91tgK440QVpZe60CHn163NfcpSi2HEwH23wkv2QAcFffqqwwW_4Pv7lPPsXpcDVZxL4aFGmciOs9OpmeHudtzeoApPYLUiZTes_fTSbs7GoMOW9HgXapUjtgDtvgp3FYQVIgXu6H7bI',
        ]));

        return view('armada.show', [
            'bus' => $bus,
            'gallery' => array_values(array_unique($gallery)),
            'upcomingBookedCount' => count($upcomingBookedDates),
        ]);
    }

    /**
     * Display the real-time bus availability calendar (G04).
     */
    public function kalender(Request $request): View
    {
        $buses = Bus::query()->orderBy('id')->get();
        $selectedBusId = (int) $request->query('bus', $buses->first()?->id ?? 0);
        $selectedBus = $buses->firstWhere('id', $selectedBusId) ?? $buses->first();

        $year = (int) $request->query('year', now()->year);
        $month = (int) $request->query('month', now()->month);

        if ($month < 1 || $month > 12) {
            $month = (int) now()->month;
        }

        $bookedDates = $selectedBus ? $selectedBus->bookedDatesInMonth($year, $month) : [];

        return view('armada.kalender', [
            'buses' => $buses,
            'selectedBus' => $selectedBus,
            'initialYear' => $year,
            'initialMonth' => $month,
            'initialBookedDates' => $bookedDates,
        ]);
    }

    /**
     * Return booked dates for a specific bus and month as JSON.
     */
    public function events(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'bus_id' => ['required', 'integer', 'exists:bus,id'],
            'year' => ['required', 'integer', 'min:2024', 'max:2035'],
            'month' => ['required', 'integer', 'min:1', 'max:12'],
        ]);

        $bus = Bus::findOrFail($validated['bus_id']);

        return response()->json([
            'bus_id' => $bus->id,
            'tarif_per_hari' => (float) $bus->tarif_per_hari,
            'booked_dates' => $bus->bookedDatesInMonth((int) $validated['year'], (int) $validated['month']),
        ]);
    }
}
