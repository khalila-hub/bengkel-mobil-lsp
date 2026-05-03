<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id', 'vehicle_id', 'booking_date', 'booking_time',
        'status', 'complaint'
    ];

    public function user()    { return $this->belongsTo(User::class); }
    public function vehicle() { return $this->belongsTo(Vehicle::class); }
    public function services(){ return $this->belongsToMany(Service::class, 'booking_service'); }
    public function transaction() { return $this->hasOne(Transaction::class); }
}
