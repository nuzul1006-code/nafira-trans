<?php

namespace App\Http\Controllers;

use App\Models\Bus;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CustomerDashboardController extends Controller
{
    /**
     * Display the authenticated customer portal page.
     */
    public function index(): View
    {
        $user = Auth::user();
        $buses = Bus::query()
            ->where('status', Bus::STATUS_TERSEDIA)
            ->orderBy('id')
            ->get();

        return view('pelanggan.dashboard', [
            'user' => $user,
            'buses' => $buses,
        ]);
    }
}
