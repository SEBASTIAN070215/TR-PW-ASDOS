<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    public const STATUSES = ['pending', 'antre', 'dikerjakan', 'selesai', 'dibatalkan'];

    /** Status yang masih memakai kuota & jadwal mekanik */
    public const ACTIVE = ['pending', 'antre', 'dikerjakan', 'selesai'];

    /** Alur progres yang diizinkan */
    public const FLOW = [
        'pending'    => ['antre', 'dibatalkan'],
        'antre'      => ['dikerjakan', 'dibatalkan'],
        'dikerjakan' => ['selesai', 'dibatalkan'],
        'selesai'    => [],
        'dibatalkan' => [],
    ];

    protected $fillable = [
        'user_id', 'service_type_id', 'mechanic_id', 'booking_date', 'start_time', 'end_time',
        'vehicle_name', 'plate_number', 'complaint', 'complaint_photo', 'status',
        'additional_cost', 'additional_note', 'total_cost',
    ];

    protected $casts = [
        'booking_date' => 'date',
        'additional_cost' => 'decimal:2',
        'total_cost' => 'decimal:2',
    ];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function serviceType(): BelongsTo { return $this->belongsTo(ServiceType::class); }
    public function mechanic(): BelongsTo { return $this->belongsTo(Mechanic::class); }
}
