@extends('layouts.app')

@section('content')
<div class="container">
  <h1 class="mb-3">Mes rendez-vous</h1>

  @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
  @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

  <div class="row g-4">
    <div class="col-lg-6">
      <div class="card h-100">
        <div class="card-header fw-semibold">À venir</div>
        <div class="list-group list-group-flush">
          @forelse($upcoming as $rdv)
            <div class="list-group-item">
              <div class="d-flex justify-content-between">
                <div>
                  <div class="fw-semibold">
                    {{ $rdv->doctor->display_name ?? $rdv->doctor->user->name }}
                  </div>
                  <div class="text-muted small">
                    {{ \Illuminate\Support\Carbon::parse($rdv->starts_at)->isoFormat('dddd D MMMM YYYY HH:mm') }}
                    – {{ \Illuminate\Support\Carbon::parse($rdv->ends_at)->format('HH:mm') }}
                  </div>
                  <div class="small">
                    Statut: <span class="badge rounded-pill text-bg-secondary">{{ $rdv->status }}</span>
                  </div>
                </div>
                <div class="text-end">
                  <form action="{{ route('patient.appointments.cancel', $rdv) }}" method="post" class="d-inline"
                        onsubmit="return confirm('Annuler ce rendez-vous ?');">
                    @csrf
                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-x-circle"></i> Annuler</button>
                  </form>
                  <button class="btn btn-sm btn-outline-primary" data-bs-toggle="collapse"
                          data-bs-target="#resched-{{ $rdv->id }}">
                    <i class="bi bi-calendar-event"></i> Replanifier
                  </button>
                </div>
              </div>

              <div id="resched-{{ $rdv->id }}" class="collapse mt-3">
                <form method="post" action="{{ route('patient.appointments.reschedule', $rdv) }}" class="row g-2">
                  @csrf
                  <div class="col-md-5">
                    <label class="form-label small">Début</label>
                    <input type="datetime-local" name="starts_at" class="form-control"
                           value="{{ \Illuminate\Support\Carbon::parse($rdv->starts_at)->format('Y-m-d\TH:i') }}" required>
                  </div>
                  <div class="col-md-5">
                    <label class="form-label small">Fin</label>
                    <input type="datetime-local" name="ends_at" class="form-control"
                           value="{{ \Illuminate\Support\Carbon::parse($rdv->ends_at)->format('Y-m-d\TH:i') }}" required>
                  </div>
                  <div class="col-md-2 d-flex align-items-end">
                    <button class="btn btn-primary w-100">OK</button>
                  </div>
                </form>
              </div>
            </div>
          @empty
            <div class="list-group-item text-muted">Aucun rendez-vous à venir.</div>
          @endforelse
        </div>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="card h-100">
        <div class="card-header fw-semibold">Passés</div>
        <div class="list-group list-group-flush">
          @forelse($past as $rdv)
            <div class="list-group-item">
              <div class="fw-semibold">{{ $rdv->doctor->display_name ?? $rdv->doctor->user->name }}</div>
              <div class="text-muted small">
                {{ \Illuminate\Support\Carbon::parse($rdv->starts_at)->isoFormat('dddd D MMMM YYYY HH:mm') }}
                – {{ \Illuminate\Support\Carbon::parse($rdv->ends_at)->format('HH:mm') }}
              </div>
              <div class="small">Statut: <span class="badge rounded-pill text-bg-secondary">{{ $rdv->status }}</span></div>
            </div>
          @empty
            <div class="list-group-item text-muted">Aucun rendez-vous passé.</div>
          @endforelse
        </div>
        <div class="card-footer">
          {{ $past->links() }}
        </div>
      </div>
    </div>
  </div>
</div>
@endsection