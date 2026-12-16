<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>E-Invoice {{ $booking->kode_booking }}</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #F3F8FB; color: #0F2A38; padding: 24px;">
  <div style="max-width: 600px; margin: 0 auto; background: #FFFFFF; border-radius: 16px; overflow: hidden; border: 1px solid #D4E4ED;">
    <div style="background: #19475F; color: #FFFFFF; padding: 24px;">
      <h1 style="margin: 0; font-size: 20px;">PO NAFIRA TRANS</h1>
      <p style="margin: 6px 0 0; color: #58C5FE; font-size: 13px;">E-Invoice Resmi • {{ $booking->invoiceNumber() }}</p>
    </div>
    <div style="padding: 24px;">
      <p>Halo <strong>{{ $booking->user?->name }}</strong>,</p>
      <p>Terima kasih! Pembayaran Anda untuk kode pemesanan <strong>{{ $booking->kode_booking }}</strong> telah terverifikasi lunas dan jadwal armada Anda telah terkunci.</p>
      <table style="width: 100%; border-collapse: collapse; margin: 16px 0; font-size: 14px;">
        <tr><td style="padding: 6px 0; color: #4B6473;">Armada</td><td style="padding: 6px 0; font-weight: bold;">{{ $booking->bus?->nama_bus }} ({{ $booking->bus?->plat_nomor }})</td></tr>
        <tr><td style="padding: 6px 0; color: #4B6473;">Jadwal Sewa</td><td style="padding: 6px 0; font-weight: bold;">{{ $booking->rentangTanggal() }} ({{ $booking->jumlahHari() }} Hari)</td></tr>
        <tr><td style="padding: 6px 0; color: #4B6473;">Tujuan</td><td style="padding: 6px 0; font-weight: bold;">{{ $booking->tujuan }}</td></tr>
        <tr><td style="padding: 6px 0; color: #4B6473;">Total Dibayar</td><td style="padding: 6px 0; font-weight: bold; color: #047857;">{{ $booking->formattedTotal() }}</td></tr>
      </table>
      <p>Salinan berkas <strong>E-Invoice PDF</strong> resmi terlampir pada email ini.</p>
    </div>
  </div>
</body>
</html>
