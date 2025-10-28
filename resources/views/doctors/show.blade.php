@extends('layouts.app')

@php
  $role = auth()->check() ? auth()->user()->role : null;
@endphp

@section('content')
<div class="container" style="max-width:980px;">

  <a href="{{ route('doctors.index') }}" class="btn btn-link px-0">&larr; Médecins</a>

  @if(session('success'))
    <div class="alert alert-success mb-3">{{ session('success') }}</div>
  @endif
  @if(session('error'))
    <div class="alert alert-danger mb-3">{{ session('error') }}</div>
  @endif

  @if($role === 'doctor')
    <div class="alert alert-info mb-3">Vous êtes connecté en tant que médecin. La réservation est réservée aux patients.</div>
  @endif

  <div class="card mb-4 shadow-sm">
    <div class="card-body">
      <div class="d-flex justify-content-between align-items-start">
        <div class="pe-3">
          <h3 class="mb-1">{{ $doctor->display_name }}</h3>
          <div class="text-muted">{{ $doctor->specialty->name }}</div>
          <div class="mt-2 small text-muted">
            @if(!is_null($doctor->experience_years)) Expérience: {{ $doctor->experience_years }} ans @endif
            @if($doctor->phone) • Tél: {{ $doctor->phone }} @endif
          </div>
          @if($doctor->bio)
            <p class="mt-3 mb-0">{{ $doctor->bio }}</p>
          @endif
          @if(!$doctor->is_active && in_array($role, ['admin','doctor']))
            <span class="badge text-bg-secondary mt-2">Inactif</span>
          @endif
        </div>
        @if($doctor->consultation_fee > 0)
          <div class="text-end">
            <span class="badge text-bg-success fs-6">
              {{ number_format($doctor->consultation_fee, 0, ',', ' ') }} XOF
            </span>
          </div>
        @endif
      </div>
    </div>
  </div>

  <h5 class="mb-3">Réserver un créneau</h5>

  @php
    use Illuminate\Support\Carbon;
    $makeSlots = function($a) {
      $date = $a->date;
      $start = Carbon::parse($date.' '.$a->start_time);
      $end   = Carbon::parse($date.' '.$a->end_time);
      $step  = $a->slot_duration_minutes ?? 30;
      $slots = [];
      while ($start->copy()->addMinutes($step) <= $end) {
        $slots[] = ['start'=>$start->copy(), 'end'=>$start->copy()->addMinutes($step)];
        $start->addMinutes($step);
      }
      return $slots;
    };
  @endphp

  @forelse($doctor->availabilities as $a)
    <div class="card mb-3">
      <div class="card-body">
        <strong>{{ \Illuminate\Support\Carbon::parse($a->date)->isoFormat('dddd D MMMM YYYY') }}</strong>
        <div class="text-muted small">
          {{ \Illuminate\Support\Str::substr($a->start_time,0,5) }} - {{ \Illuminate\Support\Str::substr($a->end_time,0,5) }}
          ({{ $a->slot_duration_minutes }} min)
        </div>

        <div class="mt-3 d-flex flex-wrap gap-2">
          @foreach($makeSlots($a) as $slot)
            @if(($role === 'patient' || $role === null) && $doctor->is_active)
              <form method="post" action="{{ route('appointments.store', $doctor) }}">
                @csrf
                <input type="hidden" name="starts_at" value="{{ $slot['start']->format('Y-m-d H:i') }}">
                <input type="hidden" name="ends_at" value="{{ $slot['end']->format('Y-m-d H:i') }}">
                <button class="btn btn-sm btn-outline-success" style="min-width:110px;">
                  {{ $slot['start']->format('H:i') }} - {{ $slot['end']->format('H:i') }}
                </button>
              </form>
            @else
              <button class="btn btn-sm btn-outline-success" style="min-width:110px;" disabled
                title="{{ $doctor->is_active ? 'Réservation réservée aux patients' : 'Médecin inactif' }}">
                {{ $slot['start']->format('H:i') }} - {{ $slot['end']->format('H:i') }}
              </button>
            @endif
          @endforeach
        </div>
      </div>
    </div>
  @empty
    <div class="alert alert-info">Aucune disponibilité publiée pour le moment.</div>
  @endforelse

</div>
@endsection