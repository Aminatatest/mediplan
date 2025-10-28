<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorAdminController extends Controller
{
    public function index(Request $request)
    {
        $qs = \App\Models\Doctor::with(['user','specialty'])->orderBy('id','desc');
if ($request->filled('only')) {
    $qs->where('is_active', $request->get('only') === 'active');
}
$doctors = $qs->paginate(15);
return view('admin.doctors.index', compact('doctors'));
    }

    public function toggle(Doctor $doctor)
    {
        $doctor->update(['is_active' => !$doctor->is_active]);
        return back()->with('success', $doctor->is_active ? 'Médecin activé.' : 'Médecin désactivé.');
    }
}