<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceReport extends Model
{
    use HasFactory;


    protected $fillable = [
        'appointment_id', 'technician_id', 'summary', 'materials', 'cost', 'rating'
    ];

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    public function technician()
    {
        return $this->belongsTo(User::class, 'technician_id');
    }
}
