<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'bus_id' => ['required', 'integer', 'exists:bus,id'],
            // Pemesanan minimal H-1 (besok) dari hari pemesanan.
            'tgl_mulai' => ['required', 'date_format:Y-m-d', 'after_or_equal:tomorrow'],
            'tgl_selesai' => ['required', 'date_format:Y-m-d', 'after_or_equal:tgl_mulai'],
            'tujuan' => ['required', 'string', 'max:150'],
            'titik_jemput' => ['required', 'string', 'max:150'],
            'jumlah_penumpang' => ['required', 'integer', 'min:1'],
            'catatan' => ['nullable', 'string', 'max:500'],
            'setuju' => ['accepted'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'bus_id.required' => 'Silakan pilih armada terlebih dahulu.',
            'bus_id.exists' => 'Armada yang dipilih tidak ditemukan.',
            'tgl_mulai.required' => 'Tanggal berangkat wajib diisi.',
            'tgl_mulai.date_format' => 'Format tanggal berangkat tidak valid (YYYY-MM-DD).',
            'tgl_mulai.after_or_equal' => 'Pemesanan minimal H-1: tanggal berangkat paling cepat besok.',
            'tgl_selesai.required' => 'Tanggal selesai wajib diisi.',
            'tgl_selesai.date_format' => 'Format tanggal selesai tidak valid (YYYY-MM-DD).',
            'tgl_selesai.after_or_equal' => 'Tanggal selesai tidak boleh lebih awal dari tanggal berangkat.',
            'tujuan.required' => 'Kota tujuan wisata wajib diisi.',
            'tujuan.max' => 'Tujuan perjalanan maksimal 150 karakter.',
            'titik_jemput.required' => 'Alamat titik penjemputan wajib diisi.',
            'titik_jemput.max' => 'Titik penjemputan maksimal 150 karakter.',
            'jumlah_penumpang.required' => 'Jumlah penumpang wajib diisi.',
            'jumlah_penumpang.integer' => 'Jumlah penumpang harus berupa bilangan bulat.',
            'jumlah_penumpang.min' => 'Jumlah penumpang minimal 1 orang.',
            'catatan.max' => 'Catatan maksimal 500 karakter.',
            'setuju.accepted' => 'Anda harus menyetujui Syarat & Ketentuan sewa terlebih dahulu.',
        ];
    }
}
