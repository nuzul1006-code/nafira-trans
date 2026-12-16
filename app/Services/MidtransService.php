<?php

namespace App\Services;

use App\Mail\BookingInvoicePaidMail;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class MidtransService
{
    public function __construct(
        private readonly InvoicePdfService $invoicePdfService
    ) {}

    public function serverKey(): string
    {
        return trim((string) config('services.midtrans.server_key', ''));
    }

    public function clientKey(): string
    {
        return trim((string) config('services.midtrans.client_key', ''));
    }

    public function isProduction(): bool
    {
        return (bool) config('services.midtrans.is_production', false);
    }

    public function isConfigured(): bool
    {
        return $this->serverKey() !== '' && $this->clientKey() !== '';
    }

    public function snapJsUrl(): string
    {
        return $this->isProduction()
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    }

    public function snapApiUrl(): string
    {
        return $this->isProduction()
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';
    }

    /**
     * Minta Snap Token dari REST API Midtrans bila kredensial tersedia;
     * bila kosong (mode lokal tanpa kunci), kembalikan null agar halaman memakai simulator terpadu.
     */
    public function createSnapToken(Booking $booking, Payment $payment): ?string
    {
        if (! $this->isConfigured()) {
            return null;
        }

        $booking->loadMissing(['user', 'bus']);
        $grossAmount = (int) round((float) $booking->total_biaya);
        $days = $booking->jumlahHari();
        $dailyRate = (int) round((float) ($booking->bus?->tarif_per_hari ?? $grossAmount));

        $payload = [
            'transaction_details' => [
                'order_id' => $payment->order_id,
                'gross_amount' => $dailyRate * $days,
            ],
            'item_details' => [
                [
                    'id' => 'BUS-' . $booking->bus_id,
                    'price' => $dailyRate,
                    'quantity' => $days,
                    'name' => mb_substr(($booking->bus?->nama_bus ?? 'Sewa Bus Nafira') . ' (' . $booking->kode_booking . ')', 0, 50),
                ],
            ],
            'customer_details' => [
                'first_name' => $booking->user?->name ?? 'Pelanggan',
                'email' => $booking->user?->email ?? 'pelanggan@nafiratrans.com',
                'phone' => $booking->user?->no_hp ?? '',
            ],
        ];

        try {
            $response = Http::withBasicAuth($this->serverKey(), '')
                ->acceptJson()
                ->timeout(10)
                ->post($this->snapApiUrl(), $payload);

            if ($response->successful() && is_string($response->json('token'))) {
                return $response->json('token');
            }

            Log::warning('Midtrans Snap API gagal membuat token', [
                'order_id' => $payment->order_id,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
        } catch (\Throwable $e) {
            Log::warning('Midtrans Snap API exception: ' . $e->getMessage(), [
                'order_id' => $payment->order_id,
            ]);
        }

        return null;
    }

    /**
     * Verifikasi tanda tangan SHA-512 resmi Midtrans:
     * SHA512(order_id + status_code + gross_amount + ServerKey)
     */
    public function verifySignature(string $orderId, string $statusCode, string $grossAmount, string $signatureKey): bool
    {
        $serverKey = $this->serverKey();
        if ($serverKey === '') {
            return false;
        }

        $expected = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        return hash_equals($expected, strtolower(trim($signatureKey)));
    }

    /**
     * Proses payload webhook notifikasi Midtrans secara atomik & idempoten.
     *
     * @param  array<string, mixed>  $payload
     */
    public function handleNotification(array $payload): Payment
    {
        $orderId = (string) ($payload['order_id'] ?? '');
        $txStatus = strtolower((string) ($payload['transaction_status'] ?? ''));
        $fraudStatus = strtolower((string) ($payload['fraud_status'] ?? 'accept'));
        $paymentType = (string) ($payload['payment_type'] ?? 'Midtrans Snap');
        $transactionId = (string) ($payload['transaction_id'] ?? ('MT-' . strtoupper(substr(md5($orderId), 0, 8))));

        $channelLabel = $this->formatChannelLabel($paymentType, $payload);

        [$payment, $justSettled] = DB::transaction(function () use ($orderId, $txStatus, $fraudStatus, $channelLabel, $transactionId) {
            $payment = Payment::query()
                ->where('order_id', $orderId)
                ->lockForUpdate()
                ->firstOrFail();

            $booking = Booking::query()
                ->whereKey($payment->booking_id)
                ->lockForUpdate()
                ->firstOrFail();

            $wasPaid = $payment->status === Payment::STATUS_BERHASIL;
            $justSettled = false;

            if ($txStatus === 'settlement' || ($txStatus === 'capture' && $fraudStatus === 'accept')) {
                $payment->update([
                    'transaction_id' => $transactionId,
                    'metode' => $channelLabel,
                    'status' => Payment::STATUS_BERHASIL,
                    'paid_at' => $payment->paid_at ?? now(),
                ]);

                if ($booking->status === Booking::STATUS_MENUNGGU_PEMBAYARAN) {
                    $booking->update(['status' => Booking::STATUS_DIPROSES]);
                }

                $justSettled = ! $wasPaid;
            } elseif ($txStatus === 'pending') {
                if (! $wasPaid) {
                    $payment->update([
                        'transaction_id' => $transactionId,
                        'metode' => $channelLabel,
                        'status' => Payment::STATUS_TERTUNDA,
                    ]);
                }
            } elseif ($txStatus === 'expire') {
                if (! $wasPaid) {
                    $payment->update([
                        'transaction_id' => $transactionId,
                        'metode' => $channelLabel,
                        'status' => Payment::STATUS_KEDALUWARSA,
                    ]);

                    if ($booking->status === Booking::STATUS_MENUNGGU_PEMBAYARAN) {
                        $booking->update(['status' => Booking::STATUS_DIBATALKAN]);
                    }
                }
            } elseif (in_array($txStatus, ['deny', 'cancel', 'failure'], true)) {
                if (! $wasPaid) {
                    $payment->update([
                        'transaction_id' => $transactionId,
                        'metode' => $channelLabel,
                        'status' => Payment::STATUS_GAGAL,
                    ]);

                    if ($booking->status === Booking::STATUS_MENUNGGU_PEMBAYARAN) {
                        $booking->update(['status' => Booking::STATUS_DIBATALKAN]);
                    }
                }
            }

            return [$payment->fresh(['booking.user', 'booking.bus']), $justSettled];
        });

        if ($justSettled && $payment->booking) {
            $this->dispatchInvoiceEmail($payment->booking);
        }

        return $payment;
    }

    /**
     * Simulasi pelunasan Midtrans Snap untuk pengujian lokal / demo akademik.
     */
    public function simulateSettlement(Booking $booking, string $channel = 'BCA Virtual Account'): Payment
    {
        $prefix = match (true) {
            str_contains(strtolower($channel), 'qris') => 'MT-QR-',
            str_contains(strtolower($channel), 'gopay'),
            str_contains(strtolower($channel), 'ovo'),
            str_contains(strtolower($channel), 'shopee') => 'MT-EW-',
            default => 'MT-VA-',
        };

        [$payment, $justSettled] = DB::transaction(function () use ($booking, $channel, $prefix) {
            $lockedBooking = Booking::query()->whereKey($booking->id)->lockForUpdate()->firstOrFail();
            $payment = Payment::ensureForBooking($lockedBooking);
            $wasPaid = $payment->status === Payment::STATUS_BERHASIL;

            $payment->update([
                'transaction_id' => $payment->transaction_id ?: ($prefix . str_pad((string) ($payment->id * 137 + 991000), 6, '0', STR_PAD_LEFT)),
                'metode' => $channel,
                'status' => Payment::STATUS_BERHASIL,
                'paid_at' => $payment->paid_at ?? now(),
            ]);

            if ($lockedBooking->status === Booking::STATUS_MENUNGGU_PEMBAYARAN) {
                $lockedBooking->update(['status' => Booking::STATUS_DIPROSES]);
            }

            return [$payment->fresh(['booking.user', 'booking.bus']), ! $wasPaid];
        });

        if ($justSettled && $payment->booking) {
            $this->dispatchInvoiceEmail($payment->booking);
        }

        return $payment;
    }

    public function dispatchInvoiceEmail(Booking $booking): void
    {
        $booking->loadMissing(['user', 'bus', 'payments']);

        if (! $booking->user?->email) {
            return;
        }

        try {
            $pdf = $this->invoicePdfService->generate($booking);
            $filename = $this->invoicePdfService->filename($booking);

            Mail::to($booking->user->email)->send(new BookingInvoicePaidMail($booking, $pdf, $filename));
        } catch (\Throwable $e) {
            Log::warning('Gagal mengirim email E-Invoice: ' . $e->getMessage(), [
                'booking_id' => $booking->id,
            ]);
        }
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function formatChannelLabel(string $paymentType, array $payload): string
    {
        $type = strtolower($paymentType);

        if ($type === 'bank_transfer') {
            $bank = strtoupper((string) ($payload['va_numbers'][0]['bank'] ?? $payload['bank'] ?? 'BCA'));

            return $bank . ' Virtual Account';
        }

        return match ($type) {
            'qris' => 'QRIS Instan',
            'gopay' => 'GoPay',
            'shopeepay' => 'ShopeePay',
            'echannel' => 'Mandiri Bill Payment',
            'cstore' => 'Gerai Retail',
            default => ucwords(str_replace('_', ' ', $paymentType ?: 'Midtrans Snap')),
        };
    }
}
