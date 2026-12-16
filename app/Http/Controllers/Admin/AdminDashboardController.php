<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Bus;
use App\Models\Driver;
use App\Models\IncidentReport;
use App\Models\Payment;
use App\Models\Schedule;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        Booking::batalkanKedaluwarsa();

        $totalBuses = Bus::count();
        $readyBuses = Bus::where('status', Bus::STATUS_TERSEDIA)->count();
        $maintenanceBuses = $totalBuses - $readyBuses;

        $activeBookings = Booking::with(['user', 'bus', 'schedules.driver'])
            ->whereIn('status', [Booking::STATUS_DIPROSES, Booking::STATUS_BERJALAN])
            ->orderBy('tgl_mulai')
            ->get();

        $waitingPaymentsCount = Payment::where('status', Payment::STATUS_TERTUNDA)->count();
        $paidRevenue = (float) Payment::where('status', Payment::STATUS_BERHASIL)->sum('jumlah');

        $activeIncidents = IncidentReport::with(['reporter', 'booking.bus'])
            ->where('status', '!=', IncidentReport::STATUS_SELESAI)
            ->latest('id')
            ->get();

        $upcomingSchedules = Schedule::with(['booking.user', 'booking.bus', 'driver'])
            ->latest('waktu_berangkat')
            ->take(5)
            ->get();

        $activeDriversCount = Driver::where('status', Driver::STATUS_AKTIF)->count();

        return view('admin.dashboard', [
            'totalBuses' => $totalBuses,
            'readyBuses' => $readyBuses,
            'maintenanceBuses' => $maintenanceBuses,
            'activeBookings' => $activeBookings,
            'waitingPaymentsCount' => $waitingPaymentsCount,
            'paidRevenue' => $paidRevenue,
            'activeIncidents' => $activeIncidents,
            'upcomingSchedules' => $upcomingSchedules,
            'activeDriversCount' => $activeDriversCount,
        ]);
    }
}
