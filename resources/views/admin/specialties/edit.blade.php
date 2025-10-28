@extends('layouts.app')
@section('content')
<div class="container" style="max-width:640px;">
  <h1>Éditer: {{ $specialty->name }}</h1>
  <form method="post" action="{{ route('admin.specialties.update',$specialty) }}" class="card card-body">
    @csrf @method('PUT')
    <div class="mb-3">
      <label class="form-label">Nom</label>
      <input class="form-control" name="name" value="{{ old('name',$specialty->name) }}" required>
      @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('admin.specialties.index') }}" class="btn btn-link">Annuler</a>
      <button class="btn btn-primary">Mettre à jour</button>
    </div>
  </form>
</div>
@endsection