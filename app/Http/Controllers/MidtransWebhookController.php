<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MidtransWebhookController extends Controller
{
    public function handle(Request $request, MidtransService $midtrans): JsonResponse
    {
        $validated = $request->validate([
            'order_id' => ['required', 'string'],
            'status_code' => ['required', 'string'],
            'gross_amount' => ['required', 'string'],
            'signature_key' => ['required', 'string'],
            'transaction_status' => ['required', 'string'],
        ]);

        if (! $midtrans->verifySignature(
            $validated['order_id'],
            $validated['status_code'],
            $validated['gross_amount'],
            $validated['signature_key']
        )) {
            return response()->json([
                'message' => 'Signature key Midtrans tidak valid.',
            ], 403);
        }

        if (! Payment::where('order_id', $validated['order_id'])->exists()) {
            return response()->json([
                'message' => 'Transaksi pembayaran tidak ditemukan.',
            ], 404);
        }

        $payment = $midtrans->handleNotification($request->all());

        return response()->json([
            'message' => 'Notifikasi webhook Midtrans berhasil diproses.',
            'order_id' => $payment->order_id,
            'payment_status' => $payment->status,
            'booking_status' => $payment->booking?->status,
        ]);
    }
}
