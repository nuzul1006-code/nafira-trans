<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Bus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminFleetController extends Controller
{
    private const CATEGORY_LABELS = [
        'big-luxury' => 'Big Bus Luxury',
        'big-exec' => 'Big Bus Executive',
        'medium' => 'Medium Bus',
        'elf' => 'Elf Long',
    ];

    public function index(): View
    {
        $buses = Bus::withCount('bookings')->orderBy('id')->get();

        return view('admin.armada.index', [
            'buses' => $buses,
        ]);
    }

    public function create(): View
    {
        return view('admin.armada.form', [
            'bus' => new Bus(['status' => Bus::STATUS_TERSEDIA, 'kategori' => 'big-exec']),
            'isEdit' => false,
            'categories' => self::CATEGORY_LABELS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $bus = Bus::create($data);

        return redirect()->route('admin.armada.index')
            ->with('status', "Armada {$bus->nama_bus} ({$bus->plat_nomor}) berhasil ditambahkan.");
    }

    public function show(Bus $armada): View
    {
        $armada->load(['bookings' => fn ($q) => $q->with('user')->latest('id')->take(8)]);

        return view('admin.armada.show', [
            'bus' => $armada,
        ]);
    }

    public function edit(Bus $armada): View
    {
        return view('admin.armada.form', [
            'bus' => $armada,
            'isEdit' => true,
            'categories' => self::CATEGORY_LABELS,
        ]);
    }

    public function update(Request $request, Bus $armada): RedirectResponse
    {
        $data = $this->validatedData($request, $armada->id);
        $armada->update($data);

        return redirect()->route('admin.armada.index')
            ->with('status', "Data armada {$armada->nama_bus} ({$armada->plat_nomor}) berhasil diperbarui.");
    }

    public function destroy(Bus $armada): RedirectResponse
    {
        $hasActiveBooking = $armada->bookings()
            ->whereIn('status', [
                Booking::STATUS_MENUNGGU_PEMBAYARAN,
                Booking::STATUS_DIPROSES,
                Booking::STATUS_BERJALAN,
            ])
            ->exists();

        if ($hasActiveBooking) {
            return back()->withErrors([
                'armada' => "Armada {$armada->plat_nomor} masih memiliki pesanan aktif/terjadwal. Ubah status menjadi Perawatan bila tidak beroperasi.",
            ]);
        }

        $label = "{$armada->nama_bus} ({$armada->plat_nomor})";
        $armada->delete();

        return redirect()->route('admin.armada.index')
            ->with('status', "Armada {$label} berhasil dihapus.");
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request, ?int $ignoreId = null): array
    {
        $rawTarif = preg_replace('/[^\d]/', '', (string) $request->input('tarif_per_hari'));
        $merges = [];
        if ($rawTarif !== '') {
            $merges['tarif_per_hari'] = $rawTarif;
        }
        if ($request->has('plat_nomor')) {
            $merges['plat_nomor'] = strtoupper(trim((string) $request->input('plat_nomor')));
        }
        if ($merges !== []) {
            $request->merge($merges);
        }

        $validated = $request->validate([
            'nama_bus' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'string', Rule::in(array_keys(self::CATEGORY_LABELS))],
            'plat_nomor' => ['required', 'string', 'max:15', Rule::unique('bus', 'plat_nomor')->ignore($ignoreId)],
            'kapasitas' => ['required', 'integer', 'min:5', 'max:100'],
            'label_kapasitas' => ['nullable', 'string', 'max:40'],
            'tarif_per_hari' => ['required', 'numeric', 'min:100000'],
            'status' => ['required', 'string', Rule::in([Bus::STATUS_TERSEDIA, 'Perawatan', Bus::STATUS_TIDAK_TERSEDIA])],
            'sasis' => ['nullable', 'string', 'max:100'],
            'tahun_rilis' => ['nullable', 'string', 'max:40'],
            'konfigurasi_kursi' => ['nullable', 'string', 'max:60'],
            'fasilitas' => ['nullable', 'string', 'max:500'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'foto' => ['nullable', 'string', 'max:1024'],
            'foto_file' => ['nullable', 'image', 'max:3072'],
        ]);

        if ($request->hasFile('foto_file')) {
            $file = $request->file('foto_file');
            $filename = 'bus-' . time() . '-' . preg_replace('/[^a-zA-Z0-9.\-_]/', '', $file->getClientOriginalName());
            $destDir = public_path('uploads/armada');
            if (! is_dir($destDir)) {
                mkdir($destDir, 0755, true);
            }
            $file->move($destDir, $filename);
            $validated['foto'] = asset('uploads/armada/' . $filename);
        }

        unset($validated['foto_file']);
        $validated['plat_nomor'] = strtoupper(trim($validated['plat_nomor']));
        $validated['label_kategori'] = self::CATEGORY_LABELS[$validated['kategori']];
        $validated['label_kapasitas'] = trim((string) ($validated['label_kapasitas'] ?? '')) !== ''
            ? trim((string) $validated['label_kapasitas'])
            : ($validated['kapasitas'] . ' Kursi');

        return $validated;
    }
}
