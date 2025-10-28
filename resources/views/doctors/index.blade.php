@extends('layouts.app')
@section('content')
@php
  $cities = $cities ?? collect();
  $city = $city ?? '';
@endphp
<div class="hero mb-4">
  <h1 class="mb-1"><i class="bi bi-heart-pulse"></i> Médecins</h1>
  <p class="mb-0">Trouvez un spécialiste et réservez en quelques clics.</p>
</div>
<div class="container">
  <h1 class="mb-4">Médecins</h1>

  <form method="get" class="row g-2 mb-4">
    <div class="col-md-6">
      <select name="specialty_id" class="form-select" onchange="this.form.submit()">
        <option value="">Toutes les spécialités</option>
        @foreach($specialties as $s)
          <option value="{{ $s->id }}" {{ (string)$specialtyId === (string)$s->id ? 'selected' : '' }}>
            {{ $s->name }}
          </option>
        @endforeach
      </select>
    </div>
    <div class="col-md-2">
      <button type="submit" class="btn btn-primary w-100">Filtrer</button>
      <div class="col-md-4">
  <select name="city" class="form-select" onchange="this.form.submit()">
    <option value="">Toutes les villes</option>
    @foreach($cities as $c)
      <option value="{{ $c }}" {{ (string)$city === (string)$c ? 'selected' : '' }}>{{ $c }}</option>
    @endforeach
  </select>
</div>
    </div>
  </form>

  @if($doctors->count() === 0)
    <div class="alert alert-info">Aucun médecin trouvé.</div>
  @endif

  <div class="row g-3">
    @foreach($doctors as $d)
      <div class="col-12 col-sm-6 col-lg-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-start">
              <div>
                <h5 class="card-title mb-1">{{ $d->display_name }}</h5>
                <div class="text-muted">{{ $d->specialty->name }}</div>
              </div>
              @if($d->consultation_fee > 0)
                <span class="badge text-bg-success">{{ number_format($d->consultation_fee, 0, ',', ' ') }} XOF</span>
              @endif
            </div>
            @if($d->bio)
              <p class="mt-2 mb-0 small text-muted">{{ \Illuminate\Support\Str::limit($d->bio, 120) }}</p>
            @endif
            <div class="mt-3 d-flex gap-2 align-items-center small text-muted">
              @if(!is_null($d->experience_years)) <span>Exp: {{ $d->experience_years }} ans</span>@endif
              @if($d->phone) <span>• {{ $d->phone }}</span>@endif
            </div>
          </div>
          <div class="card-footer bg-transparent border-0 pt-0">
            <a href="{{ route('doctors.show',$d) }}" class="btn btn-outline-primary w-100">Voir les disponibilités</a>
          </div>
        </div>
      </div>
    @endforeach
  </div>
@php $role = auth()->user()->role ?? null; @endphp
@if(!$d->is_active && in_array($role,['admin','doctor']))
  <span class="badge text-bg-secondary ms-2">Inactif</span>
@endif
  <div class="mt-4">
    {{ $doctors->withQueryString()->links() }}
  </div>
</div>
@endsection