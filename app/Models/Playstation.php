<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Playstation extends Model
{
    protected $fillable = [
        'rental_id',
        'nomor_ps',
        'tipe_ps',
        'harga_per_jam',
        'status'
    ];

    public function rental()
    {
        return $this->belongsTo(Rental::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}