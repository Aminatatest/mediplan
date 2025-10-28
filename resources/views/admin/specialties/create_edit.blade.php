@extends('layouts.app')
@section('content')
<div class="container" style="max-width:640px;">
  <h1>Nouvelle spécialité</h1>
  <form method="post" action="{{ route('admin.specialties.store') }}" class="card card-body">
    @csrf
    <div class="mb-3">
      <label class="form-label">Nom</label>
      <input class="form-control" name="name" value="{{ old('name') }}" required>
      @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('admin.specialties.index') }}" class="btn btn-link">Annuler</a>
      <button class="btn btn-success">Enregistrer</button>
    </div>
  </form>
</div>
@endsection