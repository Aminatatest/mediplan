@extends('layouts.app')

@section('content')
<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="mb-0">Mes disponibilités</h1>
    <a href="{{ route('doctor.availabilities.create') }}" class="btn btn-primary">
      <i class="bi bi-plus-circle"></i> Nouveau créneau
    </a>
  </div>

  @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
  @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

  <div class="card">
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead>
          <tr>
            <th>Date</th>
            <th>Heure</th>
            <th>Durée (min)</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($items as $a)
            <tr>
              <td>{{ \Illuminate\Support\Carbon::parse($a->date)->isoFormat('dddd D MMMM YYYY') }}</td>
              <td>{{ \Illuminate\Support\Str::substr($a->start_time,0,5) }} - {{ \Illuminate\Support\Str::substr($a->end_time,0,5) }}</td>
              <td>{{ $a->slot_duration_minutes }}</td>
              <td class="text-end">
                <a href="{{ route('doctor.availabilities.edit', $a) }}" class="btn btn-sm btn-outline-secondary">
                  <i class="bi bi-pencil-square"></i> Modifier
                </a>
                <form action="{{ route('doctor.availabilities.destroy', $a) }}" method="post" class="d-inline"
                      onsubmit="return confirm('Supprimer ce créneau ?');">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-trash"></i> Supprimer
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="4" class="text-center text-muted py-4">Aucun créneau pour le moment.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="mt-3">
    {{ $items->links() }}
  </div>
</div>
@endsection