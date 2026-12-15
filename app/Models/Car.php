<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    protected $fillable = [
        'code',
        'plate_no',
        'model',
        'seats',
        'transmission',
        'daily_rate',
        'is_active',
    ];
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
