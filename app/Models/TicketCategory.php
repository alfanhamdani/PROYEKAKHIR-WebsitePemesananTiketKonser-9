<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TicketCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'concert_id',
        'name',
        'price',
        'total_quota',
        'available_quota',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'total_quota' => 'integer',
            'available_quota' => 'integer',
        ];
    }

    public function scopeAvailable($query)
    {
        return $query->where('available_quota', '>', 0);
    }

    public function concert(): BelongsTo
    {
        return $this->belongsTo(Concert::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}