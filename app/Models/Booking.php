<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Booking extends Model
{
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