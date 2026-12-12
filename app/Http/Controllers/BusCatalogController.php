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
            'https://lh3.googleusercontent.com/aida/ALJJyrAM5zJ6jnFeulC1ahuRWybbna-ZftIJGdX2TKPojGm9hTqVvFltNR_tNwdFuJaue6P29yT6vYeyvtT22YAR-0thpyjy8o2g0Mt5uD7krNc5XIyGvHpKjIxBinaeK6YiUvqpcMK0Pzenqd-T1m-SohLD5MwopfCY-LIkoco2N-ELKE6QouVLmGbr54hHv2josZiHOL0bX60koxbtvgNriSYOV6s3Lw3EgeptmDuG5vtOvAlNhvhZYJ4YOB6Bog',
            'https://lh3.googleusercontent.com/aida/ALJJyrD19N8v3lNyIFlXXXsv_p0BOhUEWSvRgVFPXqwi_LJSya3tiEwpIQ1BYispp__CNzjXIYTMBDG4ZGtB1h1ooHSx8mqOpjc5wW2pE7xYrR6fiUjb9MJEPaXw9fQv13pO4UlkCHNL7qspTXM_pB5xeRwzP62G6K5tgBGkXryDZE6T3BrHqBjeY9ATey74N75VlyaP2yCrRffrqPN5ESYFlJdX513qEwFZCwUyI49BUIrUKHmPAiH8k_5t3Wrw',
            'https://lh3.googleusercontent.com/aida/ALJJyrCkjAMfnhNH_1sHH9jmudp98xaa3-sVZrDqEAIha2Tj85fSVwGjTT69HbRxmpbDhhJU2pVDt70EtchGhX2BlhfyADUiUj0zbVo1294WzXMZVxkHLt6tu5PZy9Sk5zikQQ6iEPu7z2nBQj-5ghGCpzAzKmL2EOJYS1mbqvkRv8AOJ_GJ9DkqF5K_csyCa8q_Z4jPGNVicuoWvgDPiI_asYTCMT2if9pxMO9Q-mckW6tCasUS0Q6XJ_VSgfDR',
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
