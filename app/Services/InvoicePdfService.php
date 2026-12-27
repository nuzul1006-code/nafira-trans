<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Payment;

class InvoicePdfService
{
    /**
     * Hasilkan dokumen PDF A4 asli (%PDF-1.4) tanpa ketergantungan paket eksternal.
     */
    public function generate(Booking $booking): string
    {
        $booking->loadMissing(['user', 'bus', 'payments']);
        $payment = $booking->paidPayment() ?? $booking->latestPayment();
        $isPaid = $booking->isPaid();

        $brand = (string) config('nafira.brand', 'PO Nafira Trans');
        $address = (string) config('nafira.address', 'Indramayu, Jawa Barat');
        $contact = config('nafira.email', 'Haniffakhru@gmail.com') . ' | WA ' . config('nafira.whatsapp_display', '0831-1308-2460');

        $invoiceNo = $booking->invoiceNumber();
        $issuedDate = ($payment?->paid_at ?? $booking->created_at ?? now())->translatedFormat('d F Y');
        $statusText = $isPaid ? 'LUNAS' : strtoupper($booking->status);

        $customerName = $booking->user?->name ?? 'Pelanggan Nafira Trans';
        $customerContact = trim(($booking->user?->no_hp ?: '-') . ' | ' . ($booking->user?->email ?: '-'));
        $pickup = (string) ($booking->titik_jemput ?: '-');

        $method = $payment?->metode ?: 'Midtrans Snap';
        $txRef = $payment?->transaction_id ?: ($payment?->order_id ?: '-');
        $paidInfo = $isPaid
            ? 'Terverifikasi Otomatis (' . (($payment?->paid_at ?? now())->translatedFormat('d M Y H:i')) . ' WIB)'
            : 'Menunggu Pembayaran';

        $busLine = ($booking->bus?->nama_bus ?? 'Armada Bus') . ' (' . ($booking->bus?->label_kapasitas ?? '-') . ')';
        $busSub = 'Plat ' . ($booking->bus?->plat_nomor ?? '-') . ' | Tujuan: ' . $booking->tujuan . ' | BBM & Kru Termasuk';
        $scheduleLine = $booking->rentangTanggal() . ' (' . $booking->jumlahHari() . ' Hari)';
        $rateLine = $booking->bus?->formattedTarif() ?? 'Rp 0';
        $totalLine = $booking->formattedTotal();

        $ops = [];

        // Header Banner: Ocean Navy (#19475F -> 0.098, 0.278, 0.373)
        $ops[] = '0.098 0.278 0.373 rg';
        $ops[] = '0 732 595 110 re f';

        // Sky Blue Accent Bar (#58C5FE -> 0.345, 0.773, 0.996)
        $ops[] = '0.345 0.773 0.996 rg';
        $ops[] = '0 728 595 4 re f';

        // Header Text (Left)
        $ops[] = $this->pdfText(44, 804, 'F2', 20, [1, 1, 1], strtoupper($brand));
        $ops[] = $this->pdfText(44, 785, 'F1', 9.5, [0.878, 0.949, 0.996], $this->truncate($address, 75));
        $ops[] = $this->pdfText(44, 769, 'F1', 9.5, [0.345, 0.773, 0.996], $contact);

        // Status Pill & Invoice Metadata (Right)
        $badgeColor = $isPaid ? [0.016, 0.471, 0.341] : [0.573, 0.251, 0.055];
        $ops[] = sprintf('%.3f %.3f %.3f rg 445 796 106 22 re f', $badgeColor[0], $badgeColor[1], $badgeColor[2]);
        $ops[] = $this->pdfText(462, 803, 'F2', 10, [1, 1, 1], $statusText);
        $ops[] = $this->pdfText(425, 780, 'F2', 11, [1, 1, 1], $invoiceNo);
        $ops[] = $this->pdfText(425, 765, 'F1', 9.5, [0.878, 0.949, 0.996], 'Tanggal: ' . $issuedDate);

        // Section: Ditagihkan Kepada & Detail Pembayaran Midtrans
        $ops[] = $this->pdfText(44, 695, 'F2', 9, [0.294, 0.392, 0.451], 'DITAGIHKAN KEPADA');
        $ops[] = $this->pdfText(44, 678, 'F2', 13, [0.059, 0.165, 0.220], $customerName);
        $ops[] = $this->pdfText(44, 662, 'F1', 9.5, [0.294, 0.392, 0.451], 'Jemput: ' . $this->truncate($pickup, 50));
        $ops[] = $this->pdfText(44, 647, 'F1', 9.5, [0.059, 0.165, 0.220], $this->truncate($customerContact, 54));

        $ops[] = $this->pdfText(330, 695, 'F2', 9, [0.294, 0.392, 0.451], 'DETAIL PEMBAYARAN MIDTRANS');
        $ops[] = $this->pdfText(330, 678, 'F2', 12, [0.059, 0.165, 0.220], $method);
        $ops[] = $this->pdfText(330, 662, 'F1', 9.5, [0.059, 0.165, 0.220], 'Ref: ' . $txRef . ' | Kode: ' . $booking->kode_booking);
        $ops[] = $this->pdfText(330, 647, 'F1', 9.5, [0.016, 0.471, 0.341], $paidInfo);

        // Horizontal Divider
        $ops[] = '0.831 0.894 0.929 RG 1 w 44 628 m 551 628 l S';

        // Table Header Box (#F3F8FB)
        $ops[] = '0.953 0.973 0.984 rg 44 590 507 26 re f';
        $ops[] = $this->pdfText(54, 600, 'F2', 9, [0.294, 0.392, 0.451], 'DESKRIPSI LAYANAN ARMADA');
        $ops[] = $this->pdfText(285, 600, 'F2', 9, [0.294, 0.392, 0.451], 'JADWAL SEWA');
        $ops[] = $this->pdfText(410, 600, 'F2', 9, [0.294, 0.392, 0.451], 'TARIF/HARI');
        $ops[] = $this->pdfText(488, 600, 'F2', 9, [0.294, 0.392, 0.451], 'SUBTOTAL');

        // Table Row
        $ops[] = $this->pdfText(54, 566, 'F2', 10.5, [0.059, 0.165, 0.220], $this->truncate($busLine, 42));
        $ops[] = $this->pdfText(54, 551, 'F1', 8.5, [0.294, 0.392, 0.451], $this->truncate($busSub, 62));
        $ops[] = $this->pdfText(285, 560, 'F1', 9.5, [0.059, 0.165, 0.220], $scheduleLine);
        $ops[] = $this->pdfText(410, 560, 'F1', 9.5, [0.059, 0.165, 0.220], $rateLine);
        $ops[] = $this->pdfText(480, 560, 'F2', 10, [0.059, 0.165, 0.220], $totalLine);

        $ops[] = '0.831 0.894 0.929 RG 1 w 44 534 m 551 534 l S';

        // Passenger & Notes Row
        $notes = 'Jumlah Penumpang: ' . $booking->jumlah_penumpang . ' orang' . ($booking->catatan ? ' | Catatan: ' . $booking->catatan : '');
        $ops[] = $this->pdfText(54, 514, 'F1', 9, [0.294, 0.392, 0.451], $this->truncate($notes, 88));

        // Totals Summary Box
        $ops[] = '0.953 0.973 0.984 rg 335 420 216 78 re f';
        $ops[] = $this->pdfText(348, 478, 'F1', 9.5, [0.294, 0.392, 0.451], 'Subtotal Sewa Armada');
        $ops[] = $this->pdfText(465, 478, 'F1', 9.5, [0.059, 0.165, 0.220], $totalLine);
        $ops[] = $this->pdfText(348, 460, 'F1', 9.5, [0.294, 0.392, 0.451], 'Biaya Layanan & BBM Kru');
        $ops[] = $this->pdfText(465, 460, 'F2', 9.5, [0.016, 0.471, 0.341], 'Termasuk');
        $ops[] = '0.831 0.894 0.929 RG 1 w 348 449 m 538 449 l S';
        $ops[] = $this->pdfText(348, 432, 'F2', 11, [0.059, 0.165, 0.220], $isPaid ? 'Total Lunas' : 'Total Tagihan');
        $ops[] = $this->pdfText(452, 432, 'F2', 12, [0.122, 0.420, 0.478], $totalLine);

        // Verification Box (Left bottom)
        $ops[] = '0.953 0.973 0.984 rg 44 420 270 60 re f';
        $ops[] = $this->pdfText(56, 458, 'F2', 9.5, [0.059, 0.165, 0.220], 'Verifikasi Keaslian Dokumen E-Invoice');
        $ops[] = $this->pdfText(56, 442, 'F1', 8.5, [0.294, 0.392, 0.451], 'Dokumen ini diterbitkan secara resmi & otomatis oleh');
        $ops[] = $this->pdfText(56, 430, 'F1', 8.5, [0.294, 0.392, 0.451], 'Sistem Informasi Pemesanan Bus Pariwisata PO Nafira Trans.');

        // Footer Note
        $ops[] = $this->pdfText(44, 120, 'F1', 8.5, [0.294, 0.392, 0.451], 'Terima kasih telah mempercayakan perjalanan wisata Anda bersama PO Nafira Trans.');

        $stream = implode("\n", $ops);

        return $this->assemblePdf($stream);
    }

    public function filename(Booking $booking): string
    {
        return 'E-Invoice-' . ($booking->kode_booking ?: ('NF-' . $booking->id)) . '.pdf';
    }

    /**
     * @param  array{0:float,1:float,2:float}  $rgb
     */
    private function pdfText(float $x, float $y, string $font, float $size, array $rgb, string $text): string
    {
        $escaped = $this->escapePdfString($text);

        return sprintf(
            'BT /%s %.1f Tf %.3f %.3f %.3f rg %.1f %.1f Td (%s) Tj ET',
            $font,
            $size,
            $rgb[0],
            $rgb[1],
            $rgb[2],
            $x,
            $y,
            $escaped
        );
    }

    private function escapePdfString(string $text): string
    {
        $clean = preg_replace('/[^\x20-\x7E]/u', ' ', str_replace(['–', '—', '•'], ['-', '-', '|'], $text)) ?? '';

        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $clean);
    }

    private function truncate(string $text, int $limit): string
    {
        return mb_strlen($text) > $limit ? mb_substr($text, 0, $limit - 3) . '...' : $text;
    }

    private function assemblePdf(string $stream): string
    {
        $objects = [
            1 => '<< /Type /Catalog /Pages 2 0 R >>',
            2 => '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            3 => '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 4 0 R /F2 5 0 R >> >> /Contents 6 0 R >>',
            4 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
            5 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>',
            6 => "<< /Length " . strlen($stream) . " >>\nstream\n" . $stream . "\nendstream",
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [0 => 0];

        foreach ($objects as $num => $body) {
            $offsets[$num] = strlen($pdf);
            $pdf .= "{$num} 0 obj\n{$body}\nendobj\n";
        }

        $xrefPos = strlen($pdf);
        $count = count($objects) + 1;
        $pdf .= "xref\n0 {$count}\n";
        $pdf .= "0000000000 65535 f \n";

        for ($i = 1; $i <= count($objects); $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }

        $pdf .= "trailer\n<< /Size {$count} /Root 1 0 R >>\nstartxref\n{$xrefPos}\n%%EOF";

        return $pdf;
    }
}
