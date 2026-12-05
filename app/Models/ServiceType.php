<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServiceType extends Model
{
    protected $fillable = ['name', 'description', 'price', 'duration_minutes', 'image'];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
