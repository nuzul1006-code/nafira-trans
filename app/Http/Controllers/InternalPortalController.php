<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Bus;
use App\Models\Driver;
use App\Models\IncidentReport;
use App\Models\User;
use Illuminate\View\View;

class InternalPortalController extends Controller
{
    public function admin(): View
    {
        return view('portal.dashboard', [
            'portalTitle' => 'Dashboard Admin Nafira Trans',
            'portalCode' => 'Pusat Kendali Operasional',
            'metrics' => [
                ['label' => 'Total Armada Bus', 'value' => Bus::count() . ' Unit', 'icon' => 'directions_bus'],
                ['label' => 'Pengemudi Aktif', 'value' => Driver::where('status', Driver::STATUS_AKTIF)->count() . ' Orang', 'icon' => 'badge'],
                ['label' => 'Total Pemesanan', 'value' => Booking::count() . ' Pesanan', 'icon' => 'event_note'],
                ['label' => 'Laporan Kejadian', 'value' => IncidentReport::count() . ' Laporan', 'icon' => 'warning'],
            ],
        ]);
    }

    public function owner(): View
    {
        return view('portal.dashboard', [
            'portalTitle' => 'Dashboard Executive Owner',
            'portalCode' => 'Ringkasan Eksekutif',
            'metrics' => [
                ['label' => 'Total Armada', 'value' => Bus::count() . ' Unit', 'icon' => 'directions_bus'],
                ['label' => 'Total Pelanggan', 'value' => User::where('role', User::ROLE_PELANGGAN)->count() . ' Akun', 'icon' => 'groups'],
                ['label' => 'Transaksi Diproses', 'value' => Booking::where('status', Booking::STATUS_DIPROSES)->count() . ' Trip', 'icon' => 'payments'],
                ['label' => 'Staf & Admin', 'value' => User::whereIn('role', User::STAFF_ROLES)->count() . ' Akun', 'icon' => 'shield_person'],
            ],
        ]);
    }

    public function karyawan(): View
    {
        return view('portal.dashboard', [
            'portalTitle' => 'Dashboard Operasional Karyawan',
            'portalCode' => 'Operasional & SPJ Karyawan',
            'metrics' => [
                ['label' => 'Armada Tersedia', 'value' => Bus::where('status', Bus::STATUS_TERSEDIA)->count() . ' Unit', 'icon' => 'directions_bus'],
                ['label' => 'Pesanan Terjadwal', 'value' => Booking::where('status', Booking::STATUS_DIPROSES)->count() . ' Trip', 'icon' => 'calendar_month'],
                ['label' => 'Pengemudi Siaga', 'value' => Driver::where('status', Driver::STATUS_AKTIF)->count() . ' Orang', 'icon' => 'person_pin'],
                ['label' => 'Alert Darurat Aktif', 'value' => IncidentReport::where('status', '!=', IncidentReport::STATUS_SELESAI)->count() . ' Alert', 'icon' => 'notifications_active'],
            ],
        ]);
    }
}
