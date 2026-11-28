<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScanLog extends Model
{
    protected $guarded = ['id'];

    public function petugas()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function concert()
    {
        return $this->belongsTo(Concert::class);
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}