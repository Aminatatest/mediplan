@extends('layouts.app')
@section('content')
<div class="container" style="max-width:760px;">
  <h1 class="mb-3">Mon profil</h1>
  @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

  <div class="card">
    <div class="card-body">
      <form method="post" action="{{ route('doctor.profile.update') }}" class="row g-3">
        @csrf
        <div class="col-md-6">
          <label class="form-label">Prénom</label>
          <input class="form-control" name="first_name" value="{{ old('first_name', $doctor->first_name) }}">
          @error('first_name') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
          <label class="form-label">Nom</label>
          <input class="form-control" name="last_name" value="{{ old('last_name', $doctor->last_name) }}">
          @error('last_name') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-6">
          <label class="form-label">Téléphone</label>
          <input class="form-control" name="phone" value="{{ old('phone', $doctor->phone) }}">
          @error('phone') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
          <label class="form-label">Ville</label>
          <input class="form-control" name="city" value="{{ old('city', $doctor->city) }}">
          @error('city') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-6">
          <label class="form-label">Expérience (années)</label>
          <input type="number" min="0" max="60" class="form-control" name="experience_years"
                 value="{{ old('experience_years', $doctor->experience_years) }}">
          @error('experience_years') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
          <label class="form-label">Tarif consultation</label>
          <select name="consultation_fee" class="form-select">
            @foreach([15000,20000] as $fee)
              <option value="{{ $fee }}" {{ (int)old('consultation_fee',$doctor->consultation_fee)===$fee ? 'selected':'' }}>
                {{ number_format($fee, 0, ',', ' ') }} XOF
              </option>
            @endforeach
          </select>
          @error('consultation_fee') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-6">
          <label class="form-label">Spécialité</label>
          <select name="specialty_id" class="form-select">
            @foreach($specialties as $s)
              <option value="{{ $s->id }}" {{ (string)old('specialty_id',$doctor->specialty_id)===(string)$s->id ? 'selected':'' }}>
                {{ $s->name }}
              </option>
            @endforeach
          </select>
          @error('specialty_id') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        <div class="col-12">
          <label class="form-label">Bio</label>
          <textarea class="form-control" name="bio" rows="4">{{ old('bio', $doctor->bio) }}</textarea>
          @error('bio') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        <div class="col-12 d-flex gap-2">
          <button class="btn btn-primary">Enregistrer</button>
          <a href="{{ route('doctor.availabilities.index') }}" class="btn btn-outline-secondary">Gérer mes disponibilités</a>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection