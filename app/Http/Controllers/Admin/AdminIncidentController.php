<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\IncidentReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminIncidentController extends Controller
{
    public function index(): View
    {
        $incidents = IncidentReport::with(['reporter', 'booking.bus', 'handler'])
            ->latest('id')
            ->get();

        $activePanicCount = $incidents->where('status', '!=', IncidentReport::STATUS_SELESAI)->count();

        return view('admin.kejadian.index', [
            'incidents' => $incidents,
            'activePanicCount' => $activePanicCount,
        ]);
    }

    public function show(IncidentReport $kejadian): View
    {
        $kejadian->load(['reporter', 'booking.bus', 'booking.schedules.driver', 'handler']);

        return view('admin.kejadian.show', [
            'incident' => $kejadian,
        ]);
    }

    public function updateStatus(Request $request, IncidentReport $kejadian): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in([
                IncidentReport::STATUS_DIKIRIM,
                IncidentReport::STATUS_DITANGANI,
                IncidentReport::STATUS_SELESAI,
            ])],
        ]);

        $newStatus = $validated['status'];
        $updates = [
            'status' => $newStatus,
            'handled_by' => $request->user()->id,
        ];

        if ($newStatus === IncidentReport::STATUS_DITANGANI && ! $kejadian->responded_at) {
            $updates['responded_at'] = now();
        }

        if ($newStatus === IncidentReport::STATUS_SELESAI) {
            $updates['responded_at'] = $kejadian->responded_at ?? now();
            $updates['resolved_at'] = now();
        }

        $kejadian->update($updates);

        return redirect()->route('admin.kejadian.show', $kejadian)
            ->with('status', 'Status laporan kejadian LPR-' . str_pad((string) $kejadian->id, 3, '0', STR_PAD_LEFT) . " diperbarui menjadi {$newStatus}.");
    }
}
