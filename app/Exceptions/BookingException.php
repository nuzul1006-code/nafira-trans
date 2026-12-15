<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Kesalahan aturan bisnis pemesanan (bus bentrok, melebihi kapasitas, dll).
 * Properti $field menunjuk kolom form yang perlu menampilkan pesan.
 */
class BookingException extends RuntimeException
{
    public function __construct(string $message, public readonly string $field = 'bus_id')
    {
        parent::__construct($message);
    }
}
