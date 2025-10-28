<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DoctorProfileController extends Controller
{
    public function edit(Request $request)
    {
        $doctor = $request->user()->doctor;
        abort_unless($doctor, 403);
        $specialties = \App\Models\Specialty::orderBy('name')->get();
        return view('doctors.profile.edit', compact('doctor','specialties'));
    }

    public function update(Request $request)
    {
        $doctor = $request->user()->doctor;
        abort_unless($doctor, 403);

        $data = $request->validate([
            'first_name'        => ['nullable','string','max:100'],
            'last_name'         => ['nullable','string','max:100'],
            'bio'               => ['nullable','string','max:1000'],
            'phone'             => ['nullable','string','max:60'],
            'city'              => ['nullable','string','max:120'],
            'experience_years'  => ['nullable','integer','between:0,60'],
            'consultation_fee'  => ['required','in:15000,20000'],
            'specialty_id'      => ['required','exists:specialties,id'],
        ]);

        $doctor->update($data);

        return back()->with('success', 'Profil mis à jour.');
    }
}