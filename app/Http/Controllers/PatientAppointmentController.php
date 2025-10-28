<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class PatientAppointmentController extends Controller
{
    public function index(Request $request)
    {
        $patient = $request->user()->patient;
        abort_unless($patient, 403);

        $upcoming = Appointment::with(['doctor.user'])
            ->where('patient_id', $patient->id)
            ->where('starts_at', '>=', now())
            ->orderBy('starts_at')
            ->get();

        $past = Appointment::with(['doctor.user'])
            ->where('patient_id', $patient->id)
            ->where('starts_at', '<', now())
            ->orderByDesc('starts_at')
            ->paginate(10);

        return view('patient.appointments.index', compact('upcoming', 'past'));
    }

    public function cancel(Appointment $appointment, Request $request)
    {
        $patient = $request->user()->patient;
        abort_unless($patient && $appointment->patient_id === $patient->id, 403);

        // Interdit < 24h avant
        if (Carbon::parse($appointment->starts_at)->isBefore(now()->addDay())) {
            return back()->with('error', 'Annulation impossible à moins de 24h.');
        }

        $appointment->update(['status' => 'cancelled']);
        return back()->with('success', 'Rendez-vous annulé.');
    }

    public function reschedule(Request $request, Appointment $appointment)
    {
        $patient = $request->user()->patient;
        abort_unless($patient && $appointment->patient_id === $patient->id, 403);

        $data = $request->validate([
            'starts_at' => ['required', 'date_format:Y-m-d H:i'],
            'ends_at'   => ['required', 'date_format:Y-m-d H:i', 'after:starts_at'],
        ]);

        // Interdit < 24h avant
        if (Carbon::parse($appointment->starts_at)->isBefore(now()->addDay())) {
            return back()->with('error', 'Replanification impossible à moins de 24h.');
        }

        // Conflit sur le nouveau créneau
        $conflict = Appointment::where('doctor_id', $appointment->doctor_id)
            ->where('starts_at', $data['starts_at'])
            ->where('id', '!=', $appointment->id)
            ->exists();

        if ($conflict) {
            return back()->with('error', 'Créneau indisponible.');
        }

        $appointment->update([
            'starts_at' => Carbon::parse($data['starts_at']),
            'ends_at'   => Carbon::parse($data['ends_at']),
            'status'    => 'pending',
        ]);

        return back()->with('success', 'Rendez-vous replanifié.');
    }
}