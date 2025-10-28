<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Specialty;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index(Request $request)
{
    $specialtyId = $request->query('specialty_id');
    $city = $request->query('city');

    $query = \App\Models\Doctor::with(['user', 'specialty'])->orderBy('id', 'desc');

    if ($specialtyId) {
        $query->where('specialty_id', $specialtyId);
    }
    if ($city) {
        $query->where('city', $city);
    }

    $doctors = $query->paginate(10);
    $specialties = \App\Models\Specialty::orderBy('name')->get();

    // récupère la liste des villes présentes
    $cities = \App\Models\Doctor::whereNotNull('city')
        ->distinct()
        ->orderBy('city')
        ->pluck('city');

    return view('doctors.index', compact('doctors', 'specialties', 'specialtyId', 'cities', 'city'));
}

    public function show(Doctor $doctor)
    {
        $doctor->load(['user', 'specialty', 'availabilities' => function ($q) {
            $q->orderBy('date')->orderBy('start_time');
        }]);
if (!$doctor->is_active && !in_array(optional(auth()->user())->role, ['admin','doctor'], true)) {
    abort(404);
}
        return view('doctors.show', compact('doctor'));
    }
}