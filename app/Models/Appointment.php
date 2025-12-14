<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'service_type_id',
        'assigned_technician_id',
        'contact_name',
        'contact_phone',
        'address_line',
        'city',
        'country',
        'preferred_datetime',
        'notes',
        'status',
        'tracking_code',
    ];

    protected $casts = [
        'preferred_datetime' => 'datetime',
    ];

    public function customer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function technician()
    {
        return $this->belongsTo(User::class, 'assigned_technician_id');
    }

    public function serviceType()
    {
        return $this->belongsTo(ServiceType::class, 'service_type_id');
    }

    public function statusHistories()
    {
        return $this->hasMany(AppointmentStatusHistory::class);
    }

    public function reports()
    {
        return $this->hasMany(ServiceReport::class);
    }
}
