<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Support\Str;

class Concert extends Model
{
    protected $fillable = [
        'title',
        'artist',
        'venue',
        'event_date',
        'description',
        'is_published',
        'image',
        'poster',
        'thumbnail',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'datetime',
            'is_published' => 'boolean',
        ];
    }

    protected static function booted()
    {
        static::deleting(function ($concert) {
            $petugasList = $concert->petugas;

            // Putus hubungan relasi di tabel pivot concert_petugas
            $concert->petugas()->detach();

            // Hapus akun user yang bertindak sebagai petugas
            foreach ($petugasList as $petugas) {
                if ($petugas->role === 'petugas') {
                    $petugas->delete();
                }
            }
        });
    }

    public function ticketCategories(): HasMany
    {
        return $this->hasMany(TicketCategory::class);
    }

    public function bookings(): HasManyThrough
    {
        return $this->hasManyThrough(
            Booking::class,
            TicketCategory::class,
            'concert_id',
            'ticket_category_id',
            'id',
            'id'
        );
    }

    public function photoUrl(): string
    {
        $rawImage = $this->image ?? $this->poster ?? $this->thumbnail ?? null;
        if ($rawImage) {
            if (Str::startsWith($rawImage, ['http://', 'https://'])) {
                return $rawImage;
            }

            $cleanPath = ltrim($rawImage, '/');
            if (file_exists(public_path($cleanPath))) {
                return asset($cleanPath);
            }
            if (file_exists(public_path('images/concerts/' . $cleanPath))) {
                return asset('images/concerts/' . $cleanPath);
            }
            if (file_exists(public_path('storage/' . $cleanPath))) {
                return asset('storage/' . $cleanPath);
            }
        }

        $haystack = Str::lower(($this->artist ?? '') . ' ' . ($this->title ?? ''));

        $map = [
            'hindia' => 'hindia.jpeg',
            'reality club' => 'realityclub.jpeg',
            'realityclub' => 'realityclub.jpeg',
            'nadin' => 'nadin.jpeg',
            'lany' => 'lany.jpeg',
            'ndx' => 'ndx.jpeg',
            'sheila' => 'sheila.jpeg',
            'wave to earth' => 'wte.jpeg',
            'wte' => 'wte.jpeg',
        ];

        foreach ($map as $keyword => $filename) {
            if (Str::contains($haystack, $keyword)) {
                return asset('images/concerts/' . $filename);
            }
        }

        return asset('images/concerts/hindia.jpeg');
    }

    public function petugas()
    {
        return $this->belongsToMany(User::class, 'concert_petugas', 'concert_id', 'user_id');
    }
}