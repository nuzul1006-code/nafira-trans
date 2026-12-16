<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Attachment;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BookingInvoicePaidMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Booking $booking,
        public string $pdfBinary,
        public string $pdfFilename
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'E-Invoice Lunas ' . $this->booking->kode_booking . ' — PO Nafira Trans',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.invoice-paid',
        );
    }

    /**
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [
            Attachment::fromData(fn () => $this->pdfBinary, $this->pdfFilename)
                ->withMime('application/pdf'),
        ];
    }
}
