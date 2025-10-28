<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;
    protected $fillable = ['patient_id', 'doctor_id', 'starts_at', 'ends_at', 'status'];

public function patient()
{
    return $this->belongsTo(\App\Models\Patient::class);
}

public function doctor()
{
    return $this->belongsTo(\App\Models\Doctor::class);
}
protected $casts = [
    'starts_at' => 'datetime',
    'ends_at'   => 'datetime',
];
}
