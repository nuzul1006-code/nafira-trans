<?php

namespace App\Http\Controllers;

use App\Models\Booking;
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
        Booking::batalkanKedaluwarsa();

        $allBookings = Booking::getRiwayat($user->id);
        $buses = Bus::query()
            ->where('status', Bus::STATUS_TERSEDIA)
            ->orderBy('id')
            ->get();

        return view('pelanggan.dashboard', [
            'user' => $user,
            'buses' => $buses,
            'recentBookings' => $allBookings->take(3),
            'bookingStats' => [
                'total' => $allBookings->count(),
                'menunggu' => $allBookings->where('status', Booking::STATUS_MENUNGGU_PEMBAYARAN)->count(),
                'aktif' => $allBookings->whereIn('status', [Booking::STATUS_DIPROSES, Booking::STATUS_BERJALAN])->count(),
            ],
        ]);
    }
}
