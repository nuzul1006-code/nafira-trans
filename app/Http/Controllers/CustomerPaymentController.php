<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Services\InvoicePdfService;
use App\Services\MidtransService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class CustomerPaymentController extends Controller
{
    /**
     * Halaman Pembayaran Menunggu Midtrans Snap (C06a).
     */
    public function show(Request $request, Booking $booking, MidtransService $midtrans): View|RedirectResponse
    {
        $this->authorizeOwner($request, $booking);
        Booking::batalkanKedaluwarsa();
        $booking->refresh()->load(['user', 'bus', 'payments']);

        if ($booking->isPaid()) {
            return redirect()->route('pelanggan.pembayaran.sukses', $booking);
        }

        if ($booking->status === Booking::STATUS_DIBATALKAN) {
            return redirect()->route('pelanggan.pemesanan.show', $booking)
                ->withErrors(['booking' => 'Pesanan ini telah dibatalkan atau melewati batas waktu pembayaran.']);
        }

        $payment = Payment::ensureForBooking($booking);
        $snapToken = $midtrans->createSnapToken($booking, $payment);

        return view('pembayaran.menunggu', [
            'booking' => $booking,
            'payment' => $payment,
            'snapToken' => $snapToken,
            'snapJsUrl' => $midtrans->snapJsUrl(),
            'clientKey' => $midtrans->clientKey(),
            'isMidtransLive' => $midtrans->isConfigured() && $snapToken !== null,
        ]);
    }

    /**
     * Konfirmasi / Simulasi Pelunasan Midtrans (untuk pengujian lokal & demo akademik).
     */
    public function simulate(Request $request, Booking $booking, MidtransService $midtrans): RedirectResponse
    {
        $this->authorizeOwner($request, $booking);
        Booking::batalkanKedaluwarsa();
        $booking->refresh();

        if ($booking->isPaid()) {
            return redirect()->route('pelanggan.pembayaran.sukses', $booking);
        }

        if ($booking->status === Booking::STATUS_DIBATALKAN) {
            return redirect()->route('pelanggan.pemesanan.show', $booking)
                ->withErrors(['booking' => 'Pesanan sudah dibatalkan sehingga tidak dapat dibayar.']);
        }

        $validated = $request->validate([
            'metode' => ['required', 'string', 'max:30'],
        ]);

        $midtrans->simulateSettlement($booking, $validated['metode']);

        return redirect()->route('pelanggan.pembayaran.sukses', $booking)
            ->with('status', "Pembayaran pesanan {$booking->kode_booking} berhasil diverifikasi dan E-Invoice PDF telah dikirim ke email Anda.");
    }

    /**
     * Halaman Pembayaran Berhasil (C06b).
     */
    public function success(Request $request, Booking $booking): View|RedirectResponse
    {
        $this->authorizeOwner($request, $booking);
        $booking->load(['user', 'bus', 'payments']);

        if (! $booking->isPaid()) {
            return redirect()->route('pelanggan.pembayaran.show', $booking);
        }

        return view('pembayaran.berhasil', [
            'booking' => $booking,
            'payment' => $booking->paidPayment() ?? $booking->latestPayment(),
        ]);
    }

    /**
     * Halaman Pratinjau Bukti Pemesanan / E-Invoice (C07).
     */
    public function invoice(Request $request, Booking $booking): View|RedirectResponse
    {
        $this->authorizeOwner($request, $booking);
        $booking->load(['user', 'bus', 'payments', 'schedules.driver']);

        if (! $booking->isPaid()) {
            return redirect()->route('pelanggan.pembayaran.show', $booking)
                ->withErrors(['booking' => 'E-Invoice resmi diterbitkan setelah pembayaran diverifikasi lunas.']);
        }

        return view('pembayaran.invoice', [
            'booking' => $booking,
            'payment' => $booking->paidPayment() ?? $booking->latestPayment(),
        ]);
    }

    /**
     * Unduh Berkas E-Invoice PDF A4 Resmi (C07).
     */
    public function downloadPdf(Request $request, Booking $booking, InvoicePdfService $pdfService): Response|RedirectResponse
    {
        $this->authorizeOwner($request, $booking);
        $booking->load(['user', 'bus', 'payments']);

        if (! $booking->isPaid()) {
            return redirect()->route('pelanggan.pembayaran.show', $booking)
                ->withErrors(['booking' => 'Unduh E-Invoice PDF hanya tersedia untuk pesanan yang sudah lunas.']);
        }

        $pdf = $pdfService->generate($booking);
        $filename = $pdfService->filename($booking);

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Content-Length' => (string) strlen($pdf),
        ]);
    }

    private function authorizeOwner(Request $request, Booking $booking): void
    {
        abort_unless($booking->user_id === $request->user()->id, 403, 'Pesanan ini bukan milik Anda.');
    }
}
