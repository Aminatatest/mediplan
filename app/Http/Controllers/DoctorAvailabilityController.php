<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAvailabilityRequest;
use App\Http\Requests\UpdateAvailabilityRequest;
use App\Models\Availability;
use Illuminate\Http\Request;

class DoctorAvailabilityController extends Controller
{
    public function index(Request $request)
    {
        $doctor = $request->user()->doctor;
        abort_unless($doctor, 403);

        $items = Availability::where('doctor_id', $doctor->id)
            ->orderBy('date')
            ->orderBy('start_time')
            ->paginate(12);

        return view('doctors.availabilities.index', compact('items'));
    }

    public function create(Request $request)
    {
        abort_unless($request->user()->doctor, 403);
        return view('doctors.availabilities.create');
    }

    public function store(StoreAvailabilityRequest $request)
    {
        $doctor = $request->user()->doctor;
        abort_unless($doctor, 403);

        Availability::create($request->validated() + [
            'doctor_id' => $doctor->id,
        ]);

        return redirect()
            ->route('doctor.availabilities.index')
            ->with('success', 'Créneau ajouté.');
    }

    public function edit(Availability $availability, Request $request)
    {
        $doctor = $request->user()->doctor;
        abort_unless($request->user()->role === 'admin' || ($doctor && $availability->doctor_id === $doctor->id), 403);

        return view('doctors.availabilities.edit', compact('availability'));
    }

    public function update(UpdateAvailabilityRequest $request, Availability $availability)
    {
        $doctor = $request->user()->doctor;
        abort_unless($request->user()->role === 'admin' || ($doctor && $availability->doctor_id === $doctor->id), 403);

        $availability->update($request->validated());

        return redirect()
            ->route('doctor.availabilities.index')
            ->with('success', 'Créneau mis à jour.');
    }

    public function destroy(Availability $availability, Request $request)
    {
        $doctor = $request->user()->doctor;
        abort_unless($request->user()->role === 'admin' || ($doctor && $availability->doctor_id === $doctor->id), 403);

        $availability->delete();

        return back()->with('success', 'Créneau supprimé.');
    }
}