<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mechanic extends Model
{
    protected $guarded = ['id'];

    public function serviceBookings()
    {
        return $this->hasMany(ServiceBooking::class);
    }
}