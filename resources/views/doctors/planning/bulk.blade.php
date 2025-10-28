@extends('layouts.app')
@section('content')
<div class="container" style="max-width:760px;">
  <h1 class="mb-3">Créer des créneaux en lot</h1>
  @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
  @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

  <div class="card">
    <div class="card-body">
      <form method="post" action="{{ route('doctor.planning.bulk.store') }}" class="row g-3">
        @csrf
        <div class="col-md-6">
          <label class="form-label">Date début</label>
          <input type="date" class="form-control" name="start_date" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Date fin</label>
          <input type="date" class="form-control" name="end_date" required>
        </div>

        <div class="col-md-6">
          <label class="form-label">Matin (début - fin)</label>
          <div class="input-group">
            <input type="time" class="form-control" name="morning_start" value="09:00">
            <span class="input-group-text">-</span>
            <input type="time" class="form-control" name="morning_end" value="12:00">
          </div>
        </div>
        <div class="col-md-6">
          <label class="form-label">Après-midi (début - fin)</label>
          <div class="input-group">
            <input type="time" class="form-control" name="afternoon_start" value="14:00">
            <span class="input-group-text">-</span>
            <input type="time" class="form-control" name="afternoon_end" value="17:00">
          </div>
        </div>

        <div class="col-md-4">
          <label class="form-label">Durée d’un créneau (min)</label>
          <input type="number" class="form-control" name="slot_duration" min="10" max="120" step="5" value="30" required>
        </div>

        <div class="col-12">
          <label class="form-label">Jours de la semaine</label>
          <div class="d-flex flex-wrap gap-3">
            @php $wd = ['1'=>'Lun','2'=>'Mar','3'=>'Mer','4'=>'Jeu','5'=>'Ven','6'=>'Sam','7'=>'Dim']; @endphp
            @foreach($wd as $k=>$v)
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="weekdays[]" value="{{ $k }}" {{ in_array($k,['1','2','3','4','5']) ? 'checked':'' }}>
                <label class="form-check-label">{{ $v }}</label>
              </div>
            @endforeach
          </div>
        </div>

        <div class="col-12 d-flex gap-2">
          <a href="{{ route('doctor.availabilities.index') }}" class="btn btn-outline-secondary">Annuler</a>
          <button class="btn btn-primary">Générer</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection