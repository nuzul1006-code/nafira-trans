<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminPaymentController extends Controller
{
    public function index(Request $request): View
    {
        Booking::batalkanKedaluwarsa();

        $filter = (string) $request->query('status', 'all');

        $payments = Payment::with(['booking.user', 'booking.bus'])
            ->when($filter === 'refund', fn ($q) => $q->whereNotNull('refunded_at'))
            ->when(in_array($filter, [
                Payment::STATUS_BERHASIL,
                Payment::STATUS_TERTUNDA,
                Payment::STATUS_GAGAL,
                Payment::STATUS_KEDALUWARSA,
            ], true), fn ($q) => $q->where('status', $filter))
            ->latest('id')
            ->get();

        return view('admin.pembayaran.index', [
            'payments' => $payments,
            'filter' => $filter,
            'isMidtransConfigured' => trim((string) config('services.midtrans.server_key')) !== '',
        ]);
    }
}
