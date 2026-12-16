<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Services\InvoicePdfService;
use App\Services\MidtransService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminBookingController extends Controller
{
    public function index(Request $request): View
    {
        Booking::batalkanKedaluwarsa();

        $statusFilter = (string) $request->query('status', 'all');
        $validStatuses = [
            Booking::STATUS_MENUNGGU_PEMBAYARAN,
            Booking::STATUS_DIPROSES,
            Booking::STATUS_BERJALAN,
            Booking::STATUS_SELESAI,
            Booking::STATUS_DIBATALKAN,
        ];

        $bookings = Booking::with(['user', 'bus', 'payments'])
            ->when(in_array($statusFilter, $validStatuses, true), fn ($q) => $q->where('status', $statusFilter))
            ->latest('id')
            ->get();

        return view('admin.pemesanan.index', [
            'bookings' => $bookings,
            'statusFilter' => $statusFilter,
            'validStatuses' => $validStatuses,
        ]);
    }

    public function show(Booking $pemesanan): View
    {
        Booking::batalkanKedaluwarsa();
        $pemesanan->refresh()->load(['user', 'bus', 'payments', 'schedules.driver']);

        return view('admin.pemesanan.show', [
            'booking' => $pemesanan,
            'payment' => $pemesanan->paidPayment() ?? $pemesanan->latestPayment(),
        ]);
    }

    public function updateStatus(Request $request, Booking $pemesanan): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in([
                Booking::STATUS_MENUNGGU_PEMBAYARAN,
                Booking::STATUS_DIPROSES,
                Booking::STATUS_BERJALAN,
                Booking::STATUS_SELESAI,
                Booking::STATUS_DIBATALKAN,
            ])],
            'refund_jumlah' => ['nullable', 'numeric', 'min:0'],
        ]);

        $newStatus = $validated['status'];
        $pemesanan->update(['status' => $newStatus]);

        if ($newStatus === Booking::STATUS_DIBATALKAN) {
            $paidPayment = $pemesanan->paidPayment();
            if ($paidPayment) {
                $refundNominal = isset($validated['refund_jumlah']) && $validated['refund_jumlah'] !== null
                    ? min((float) $validated['refund_jumlah'], (float) $paidPayment->jumlah)
                    : (float) $paidPayment->jumlah;

                if ($refundNominal > 0) {
                    $paidPayment->update([
                        'refund_jumlah' => $refundNominal,
                        'refunded_at' => now(),
                    ]);
                }
            } else {
                $pemesanan->payments()
                    ->where('status', Payment::STATUS_TERTUNDA)
                    ->update(['status' => Payment::STATUS_GAGAL]);
            }
        }

        return redirect()->route('admin.pemesanan.show', $pemesanan)
            ->with('status', "Status pesanan {$pemesanan->kode_booking} diperbarui menjadi {$newStatus}.");
    }

    public function verifyPayment(Request $request, Booking $pemesanan, MidtransService $midtrans): RedirectResponse
    {
        $channel = (string) $request->input('metode', 'BCA Virtual Account');
        $midtrans->simulateSettlement($pemesanan, $channel);

        return redirect()->route('admin.pemesanan.show', $pemesanan)
            ->with('status', "Pembayaran pesanan {$pemesanan->kode_booking} telah diverifikasi lunas dan E-Invoice telah dikirim.");
    }

    public function invoice(Booking $pemesanan): View
    {
        $pemesanan->load(['user', 'bus', 'payments', 'schedules.driver']);

        return view('admin.pemesanan.invoice', [
            'booking' => $pemesanan,
            'payment' => $pemesanan->paidPayment() ?? $pemesanan->latestPayment(),
        ]);
    }

    public function downloadInvoicePdf(Booking $pemesanan, InvoicePdfService $pdfService): Response
    {
        $pemesanan->load(['user', 'bus', 'payments']);
        $pdf = $pdfService->generate($pemesanan);

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $pdfService->filename($pemesanan) . '"',
            'Content-Length' => (string) strlen($pdf),
        ]);
    }
}
