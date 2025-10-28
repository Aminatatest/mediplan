<?php

namespace App\Http\Controllers;

use App\Models\Availability;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DoctorPlanningController extends Controller
{
    public function create(Request $request)
    {
        abort_unless($request->user()->doctor, 403);
        // Utilise le dossier au pluriel pour être cohérent avec tes vues
        return view('doctors.planning.bulk');
    }

    public function store(Request $request)
    {
        $doctor = $request->user()->doctor;
        abort_unless($doctor, 403);

        $data = $request->validate([
            'start_date'      => ['required','date'],
            'end_date'        => ['required','date','after_or_equal:start_date'],
            'morning_start'   => ['nullable','date_format:H:i'],
            'morning_end'     => ['nullable','date_format:H:i','after:morning_start'],
            'afternoon_start' => ['nullable','date_format:H:i'],
            'afternoon_end'   => ['nullable','date_format:H:i','after:afternoon_start'],
            'slot_duration'   => ['required','integer','between:10,120'],
            'weekdays'        => ['required','array'], // valeurs '1'..'7' (Lun..Dim)
        ]);

        $start = Carbon::parse($data['start_date']);
        $end   = Carbon::parse($data['end_date']);

        for ($d = $start->copy(); $d->lte($end); $d->addDay()) {
            if (!in_array((string)$d->dayOfWeekIso, $data['weekdays'], true)) {
                continue;
            }

            if (!empty($data['morning_start']) && !empty($data['morning_end'])) {
                Availability::firstOrCreate([
                    'doctor_id'              => $doctor->id,
                    'date'                   => $d->format('Y-m-d'),
                    'start_time'             => $data['morning_start'],
                    'end_time'               => $data['morning_end'],
                    'slot_duration_minutes'  => $data['slot_duration'],
                ]);
            }

            if (!empty($data['afternoon_start']) && !empty($data['afternoon_end'])) {
                Availability::firstOrCreate([
                    'doctor_id'              => $doctor->id,
                    'date'                   => $d->format('Y-m-d'),
                    'start_time'             => $data['afternoon_start'],
                    'end_time'               => $data['afternoon_end'],
                    'slot_duration_minutes'  => $data['slot_duration'],
                ]);
            }
        }

        return redirect()
            ->route('doctor.availabilities.index')
            ->with('success', 'Créneaux générés.');
    }
}