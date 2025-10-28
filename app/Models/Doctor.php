<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'specialty_id',
        'bio',
        'first_name',
        'last_name',
        'experience_years',
        'consultation_fee',
        'phone',
        'city',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function user() { return $this->belongsTo(\App\Models\User::class); }
    public function specialty() { return $this->belongsTo(\App\Models\Specialty::class); }
    public function availabilities() { return $this->hasMany(\App\Models\Availability::class); }
    public function appointments() { return $this->hasMany(\App\Models\Appointment::class); }

    public function getDisplayNameAttribute()
    {
        $full = trim(($this->first_name.' '.$this->last_name));
        if ($full === '') {
            $full = $this->user->name ?? '';
        }
        return 'Dr '.trim($full);
    }
}