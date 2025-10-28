@extends('layouts.app')

@section('content')
<div class="container" style="max-width:720px;">
  <h1 class="mb-3">Nouveau créneau</h1>

  <div class="card">
    <div class="card-body">
      <form method="post" action="{{ route('doctor.availabilities.store') }}" class="row g-3">
        @csrf

        <div class="col-md-6">
          <label class="form-label">Date</label>
          <input type="date" name="date" class="form-control" value="{{ old('date') }}" required>
          @error('date') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-3">
          <label class="form-label">Début</label>
          <input type="time" name="start_time" class="form-control" value="{{ old('start_time') }}" required>
          @error('start_time') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-3">
          <label class="form-label">Fin</label>
          <input type="time" name="end_time" class="form-control" value="{{ old('end_time') }}" required>
          @error('end_time') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-4">
          <label class="form-label">Durée du créneau (min)</label>
          <input type="number" min="10" max="120" step="5" name="slot_duration_minutes" class="form-control"
                 value="{{ old('slot_duration_minutes', 30) }}" required>
          @error('slot_duration_minutes') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        <div class="col-12 d-flex gap-2">
          <a href="{{ route('doctor.availabilities.index') }}" class="btn btn-outline-secondary">Annuler</a>
          <button class="btn btn-primary">Enregistrer</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection