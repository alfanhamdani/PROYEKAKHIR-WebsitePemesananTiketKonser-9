<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Booking extends Model
{
    // Tambahkan 'checked_in_at' dan 'paid_at' ke dalam $fillable
    protected $fillable = [
        'booking_code',
        'ticket_code',
        'user_id',
        'concert_id',
        'ticket_category_id',
        'quantity',
        'total_price',
        'admin_fee',
        'payment_method',
        'payment_code',
        'status',
        'expires_at',
        'paid_at',
        'checked_in_at', // <-- WAJIB DITAMBAHKAN DI SINI
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'paid_at' => 'datetime',
        'checked_in_at' => 'datetime', // <-- Tambahkan juga casting datetime agar mudah diolah
    ];

    protected static function booted(): void
    {
        static::creating(function (Booking $booking) {
            if (empty($booking->ticket_code)) {
                do {
                    $code = 'CTF-' . strtoupper(Str::random(8));
                } while (static::where('ticket_code', $code)->exists());

                $booking->ticket_code = $code;
            }
        });
    }

    public function getOrGenerateTicketCode(): string
    {
        if (empty($this->ticket_code)) {
            do {
                $code = 'CTF-' . strtoupper(Str::random(8));
            } while (static::where('ticket_code', $code)->exists());

            $this->forceFill(['ticket_code' => $code])->save();
        }

        return $this->ticket_code;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function concert()
    {
        return $this->belongsTo(Concert::class);
    }

    public function ticketCategory()
    {
        return $this->belongsTo(TicketCategory::class);
    }
}