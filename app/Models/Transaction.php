<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'booking_id', 'total_service', 'total_sparepart', 'grand_total'
    ];

    public function booking() { return $this->belongsTo(Booking::class); }
    public function payment() { return $this->hasOne(Payment::class); }
}