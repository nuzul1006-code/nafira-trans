<?php

namespace App\Http\Controllers;

use App\Models\Bus;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LandingController extends Controller
{
    /**
     * Display the Nafira Trans landing page and fleet catalog.
     */
    public function index(Request $request): View
    {
        $selectedCategory = $request->query('jenis_armada', 'all');
        $tglBerangkat = $request->query('tgl_berangkat', now()->addDays(3)->format('Y-m-d'));
        $tglSelesai = $request->query('tgl_selesai', now()->addDays(5)->format('Y-m-d'));

        $buses = Bus::query()
            ->orderBy('id')
            ->get();

        $featuredBus = $buses->firstWhere('kategori', 'big-luxury') ?? $buses->first();

        return view('landing', [
            'buses' => $buses,
            'featuredBus' => $featuredBus,
            'selectedCategory' => $selectedCategory,
            'tglBerangkat' => $tglBerangkat,
            'tglSelesai' => $tglSelesai,
            'hasSearchFilter' => $request->hasAny(['tgl_berangkat', 'tgl_selesai', 'jenis_armada']),
        ]);
    }
}
