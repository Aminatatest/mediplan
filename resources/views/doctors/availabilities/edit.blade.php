@extends('layouts.app')

@section('content')
@php($a = $availability)
<div class="container" style="max-width:720px;">
  <h1 class="mb-3">Modifier le créneau</h1>

  <div class="card">
    <div class="card-body">
      <form method="post" action="{{ route('doctor.availabilities.update', $a) }}" class="row g-3">
        @csrf @method('PUT')

        <div class="col-md-6">
          <label class="form-label">Date</label>
          <input type="date" name="date" class="form-control" value="{{ old('date', $a->date) }}" required>
          @error('date') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-3">
          <label class="form-label">Début</label>
          <input type="time" name="start_time" class="form-control" value="{{ old('start_time', \Illuminate\Support\Str::substr($a->start_time,0,5)) }}" required>
          @error('start_time') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-3">
          <label class="form-label">Fin</label>
          <input type="time" name="end_time" class="form-control" value="{{ old('end_time', \Illuminate\Support\Str::substr($a->end_time,0,5)) }}" required>
          @error('end_time') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-4">
          <label class="form-label">Durée du créneau (min)</label>
          <input type="number" min="10" max="120" step="5" name="slot_duration_minutes" class="form-control"
                 value="{{ old('slot_duration_minutes', $a->slot_duration_minutes) }}" required>
          @error('slot_duration_minutes') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        <div class="col-12 d-flex gap-2">
          <a href="{{ route('doctor.availabilities.index') }}" class="btn btn-outline-secondary">Annuler</a>
          <button class="btn btn-primary">Mettre à jour</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection