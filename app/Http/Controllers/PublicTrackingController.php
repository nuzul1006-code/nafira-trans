<?php

namespace App\Http\Controllers;

use App\Models\ShareLink;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PublicTrackingController extends Controller
{
    /**
     * Tampilkan halaman pantau lokasi GPS publik melalui token share link.
     */
    public function show(string $token): View|Response
    {
        $shareLink = ShareLink::query()
            ->with([
                'booking.bus',
                'booking.schedules.driver',
                'booking.locationLogs' => fn ($q) => $q->latest('recorded_at')->limit(15),
                'booking.incidentReports' => fn ($q) => $q->latest('id')->limit(5),
            ])
            ->where('token', $token)
            ->first();

        if (! $shareLink || $shareLink->expires_at->isPast()) {
            return response()->view('tracking.public', [
                'expired' => true,
                'shareLink' => null,
                'booking' => null,
                'latestLocation' => null,
                'logs' => collect(),
            ], 410);
        }

        $booking = $shareLink->booking;
        $logs = $booking->locationLogs;
        $latestLocation = $logs->first();

        return view('tracking.public', [
            'expired' => false,
            'shareLink' => $shareLink,
            'booking' => $booking,
            'latestLocation' => $latestLocation,
            'logs' => $logs,
        ]);
    }
}
