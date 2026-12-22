<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Bus;
use App\Models\Driver;
use App\Models\IncidentReport;
use App\Models\Payment;
use App\Models\Schedule;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class OwnerPortalController extends Controller
{
    /**
     * O01 — Dashboard Eksekutif Owner (KPI + Grafik Pendapatan & Performa Armada).
     */
    public function dashboard(): View
    {
        Booking::batalkanKedaluwarsa();

        $paidPayments = Payment::query()
            ->with('booking.bus')
            ->where('status', Payment::STATUS_BERHASIL)
            ->get();

        $grossRevenue = (float) $paidPayments->sum('jumlah');
        $totalRefund = (float) $paidPayments->sum(fn (Payment $p) => (float) ($p->refund_jumlah ?? 0));
        $netRevenue = max(0, $grossRevenue - $totalRefund);

        $allBookings = Booking::with('bus')->get();
        $totalBookings = $allBookings->count();
        $activeBookingsCount = $allBookings->whereIn('status', [Booking::STATUS_DIPROSES, Booking::STATUS_BERJALAN])->count();
        $cancelledCount = $allBookings->where('status', Booking::STATUS_DIBATALKAN)->count();
        $activeIncidentsCount = IncidentReport::where('status', '!=', IncidentReport::STATUS_SELESAI)->count();

        // Tren 6 bulan terakhir (kompatibel MySQL & SQLite)
        $monthlySeries = [];
        for ($i = 5; $i >= 0; $i--) {
            $monthDate = now()->startOfMonth()->subMonths($i);
            $key = $monthDate->format('Y-m');
            $monthlySeries[$key] = [
                'label' => $monthDate->translatedFormat('M Y'),
                'revenue' => 0.0,
                'bookings' => 0,
            ];
        }

        foreach ($paidPayments as $payment) {
            $date = $payment->paid_at ?? $payment->created_at;
            $key = $date?->format('Y-m');
            if ($key && isset($monthlySeries[$key])) {
                $net = (float) $payment->jumlah - (float) ($payment->refund_jumlah ?? 0);
                $monthlySeries[$key]['revenue'] += max(0, $net);
            }
        }

        foreach ($allBookings as $booking) {
            $key = $booking->created_at?->format('Y-m');
            if ($key && isset($monthlySeries[$key])) {
                $monthlySeries[$key]['bookings']++;
            }
        }

        // Performa pendapatan per unit armada (urut menurun)
        $fleetPerformance = Bus::query()
            ->orderBy('id')
            ->get()
            ->map(function (Bus $bus) use ($paidPayments, $allBookings) {
                $busPayments = $paidPayments->filter(fn (Payment $p) => $p->booking?->bus_id === $bus->id);
                $rev = (float) $busPayments->sum(fn (Payment $p) => max(0, (float) $p->jumlah - (float) ($p->refund_jumlah ?? 0)));
                $trips = $allBookings->where('bus_id', $bus->id)->where('status', '!=', Booking::STATUS_DIBATALKAN)->count();

                return [
                    'nama' => $bus->nama_bus,
                    'plat' => $bus->plat_nomor,
                    'revenue' => $rev,
                    'trips' => $trips,
                ];
            })
            ->sortByDesc('revenue')
            ->values();

        return view('owner.dashboard', [
            'grossRevenue' => $grossRevenue,
            'totalRefund' => $totalRefund,
            'netRevenue' => $netRevenue,
            'totalBookings' => $totalBookings,
            'activeBookingsCount' => $activeBookingsCount,
            'cancelledCount' => $cancelledCount,
            'activeIncidentsCount' => $activeIncidentsCount,
            'monthlySeries' => array_values($monthlySeries),
            'fleetPerformance' => $fleetPerformance,
        ]);
    }

    /**
     * O02 — Laporan Pemesanan (+ Export CSV).
     */
    public function pemesanan(Request $request): View|Response
    {
        Booking::batalkanKedaluwarsa();

        $status = (string) $request->query('status', 'all');
        $dari = $request->query('dari');
        $sampai = $request->query('sampai');

        $bookings = Booking::query()
            ->with(['bus', 'user', 'payments'])
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->when($dari, fn ($q) => $q->whereDate('tgl_mulai', '>=', $dari))
            ->when($sampai, fn ($q) => $q->whereDate('tgl_mulai', '<=', $sampai))
            ->latest('id')
            ->get();

        if ($request->query('export') === 'csv') {
            $lines = ["Kode Booking,Pelanggan,Armada,Plat,Tanggal Mulai,Tanggal Selesai,Tujuan,Penumpang,Total Biaya,Status"];
            foreach ($bookings as $b) {
                $lines[] = implode(',', array_map(fn ($v) => '"' . str_replace('"', '""', (string) $v) . '"', [
                    $b->kode_booking,
                    $b->user?->name,
                    $b->bus?->nama_bus,
                    $b->bus?->plat_nomor,
                    $b->tgl_mulai?->toDateString(),
                    $b->tgl_selesai?->toDateString(),
                    $b->tujuan,
                    $b->jumlah_penumpang,
                    (float) $b->total_biaya,
                    $b->status,
                ]));
            }

            return response(implode("\n", $lines), 200, [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="laporan-pemesanan-nafira-trans.csv"',
            ]);
        }

        return view('owner.pemesanan', [
            'bookings' => $bookings,
            'activeStatus' => $status,
            'dari' => $dari,
            'sampai' => $sampai,
            'totalNominal' => (float) $bookings->sum('total_biaya'),
        ]);
    }

    /**
     * O03 — Laporan Pendapatan (+ Export CSV).
     */
    public function pendapatan(Request $request): View|Response
    {
        $dari = $request->query('dari');
        $sampai = $request->query('sampai');

        $payments = Payment::query()
            ->with(['booking.bus', 'booking.user'])
            ->when($dari, fn ($q) => $q->whereDate('created_at', '>=', $dari))
            ->when($sampai, fn ($q) => $q->whereDate('created_at', '<=', $sampai))
            ->latest('id')
            ->get();

        $paid = $payments->where('status', Payment::STATUS_BERHASIL);
        $pending = $payments->where('status', Payment::STATUS_TERTUNDA);

        $grossPaid = (float) $paid->sum('jumlah');
        $totalRefund = (float) $paid->sum(fn (Payment $p) => (float) ($p->refund_jumlah ?? 0));
        $netPaid = max(0, $grossPaid - $totalRefund);
        $pendingAmount = (float) $pending->sum('jumlah');

        $byMethod = $paid->groupBy(fn (Payment $p) => $p->metode ?: 'Midtrans Snap')
            ->map(fn ($group, $method) => [
                'metode' => $method,
                'count' => $group->count(),
                'total' => (float) $group->sum(fn (Payment $p) => max(0, (float) $p->jumlah - (float) ($p->refund_jumlah ?? 0))),
            ])
            ->sortByDesc('total')
            ->values();

        if ($request->query('export') === 'csv') {
            $lines = ["Order ID,Kode Booking,Pelanggan,Armada,Metode,Jumlah,Refund,Status,Waktu Bayar"];
            foreach ($payments as $p) {
                $lines[] = implode(',', array_map(fn ($v) => '"' . str_replace('"', '""', (string) $v) . '"', [
                    $p->order_id,
                    $p->booking?->kode_booking,
                    $p->booking?->user?->name,
                    $p->booking?->bus?->nama_bus,
                    $p->metode,
                    (float) $p->jumlah,
                    (float) ($p->refund_jumlah ?? 0),
                    $p->statusLabel(),
                    $p->paid_at?->format('Y-m-d H:i') ?? '-',
                ]));
            }

            return response(implode("\n", $lines), 200, [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="laporan-pendapatan-nafira-trans.csv"',
            ]);
        }

        return view('owner.pendapatan', [
            'payments' => $payments,
            'dari' => $dari,
            'sampai' => $sampai,
            'grossPaid' => $grossPaid,
            'totalRefund' => $totalRefund,
            'netPaid' => $netPaid,
            'pendingAmount' => $pendingAmount,
            'byMethod' => $byMethod,
        ]);
    }

    /**
     * O04 — Laporan Pembatalan & Refund.
     */
    public function pembatalan(): View
    {
        Booking::batalkanKedaluwarsa();

        $cancelledBookings = Booking::query()
            ->with(['bus', 'user', 'payments'])
            ->where('status', Booking::STATUS_DIBATALKAN)
            ->latest('id')
            ->get();

        $totalCancelledValue = (float) $cancelledBookings->sum('total_biaya');
        $totalRefundedValue = (float) $cancelledBookings->sum(function (Booking $b) {
            return (float) $b->payments->sum(fn (Payment $p) => (float) ($p->refund_jumlah ?? 0));
        });
        $refundedCount = $cancelledBookings->filter(fn (Booking $b) => $b->payments->contains(fn (Payment $p) => $p->isRefunded()))->count();

        return view('owner.pembatalan', [
            'cancelledBookings' => $cancelledBookings,
            'totalCancelledValue' => $totalCancelledValue,
            'totalRefundedValue' => $totalRefundedValue,
            'refundedCount' => $refundedCount,
        ]);
    }

    /**
     * O05 — Pantau Jadwal & Armada (Read-Only).
     */
    public function jadwalArmada(): View
    {
        $buses = Bus::query()->orderBy('id')->get();
        $schedules = Schedule::query()
            ->with(['booking.bus', 'booking.user', 'driver'])
            ->orderByDesc('waktu_berangkat')
            ->get();

        return view('owner.jadwal-armada', [
            'buses' => $buses,
            'schedules' => $schedules,
        ]);
    }

    /**
     * O06 — Data Karyawan & Pengemudi (Read-Only).
     */
    public function karyawan(): View
    {
        $staffUsers = User::query()
            ->whereIn('role', [User::ROLE_ADMIN, User::ROLE_KARYAWAN, User::ROLE_OWNER])
            ->orderBy('role')
            ->orderBy('name')
            ->get();

        $drivers = Driver::query()->orderBy('nama')->get();

        return view('owner.karyawan', [
            'staffUsers' => $staffUsers,
            'drivers' => $drivers,
        ]);
    }

    /**
     * O07 — Data Laporan Kejadian & Insiden (Read-Only).
     */
    public function kejadian(): View
    {
        $incidents = IncidentReport::query()
            ->with(['booking.bus', 'reporter', 'handler'])
            ->orderByDesc('is_panic')
            ->latest('id')
            ->get();

        return view('owner.kejadian', [
            'incidents' => $incidents,
            'panicCount' => $incidents->where('is_panic', true)->count(),
            'activeCount' => $incidents->where('status', '!=', IncidentReport::STATUS_SELESAI)->count(),
        ]);
    }
}
