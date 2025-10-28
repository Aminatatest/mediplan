<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AppointmentController extends Controller
{
    public function store(Request $request, \App\Models\Doctor $doctor)
{
    // Autoriser seulement patient ou admin
    if (!in_array($request->user()->role, ['patient','admin'], true)) {
        abort(403);
    }

    // Validation
    $validated = $request->validate([
        'starts_at' => ['required', 'date_format:Y-m-d H:i'],
        'ends_at'   => ['required', 'date_format:Y-m-d H:i', 'after:starts_at'],
    ]);

    // Auto-créer le profil patient si absent
    \App\Models\Patient::firstOrCreate(['user_id' => $request->user()->id]);

    // Empêcher double réservation sur ce créneau
    $exists = \App\Models\Appointment::where('doctor_id', $doctor->id)
        ->where('starts_at', $validated['starts_at'])
        ->exists();

    if ($exists) {
        return back()->with('error', 'Créneau déjà réservé.');
    }

    // Créer le rendez-vous
    \App\Models\Appointment::create([
        'patient_id' => $request->user()->patient->id,
        'doctor_id'  => $doctor->id,
        'starts_at'  => \Illuminate\Support\Carbon::parse($validated['starts_at']),
        'ends_at'    => \Illuminate\Support\Carbon::parse($validated['ends_at']),
        'status'     => 'pending',
    ]);

    return redirect()->route('doctors.show', $doctor)->with('success', 'Rendez-vous réservé.');
}
}