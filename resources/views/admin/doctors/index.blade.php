@extends('layouts.app')

@section('content')
<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="mb-0">Médecins (Admin)</h1>
    <form class="d-flex gap-2" method="get">
      <select class="form-select" name="only" onchange="this.form.submit()">
        <option value="">Tous</option>
        <option value="active" {{ request('only')==='active'?'selected':'' }}>Actifs</option>
        <option value="inactive" {{ request('only')==='inactive'?'selected':'' }}>Inactifs</option>
      </select>
    </form>
  </div>

  @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
  @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

  <div class="card">
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead>
          <tr>
            <th>#</th>
            <th>Nom</th>
            <th>Spécialité</th>
            <th>Ville</th>
            <th>Tarif</th>
            <th>Statut</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($doctors as $d)
            <tr>
              <td>{{ $d->id }}</td>
              <td>{{ $d->display_name }}</td>
              <td>{{ $d->specialty->name ?? '-' }}</td>
              <td>{{ $d->city ?? '-' }}</td>
              <td>{{ number_format($d->consultation_fee,0,',',' ') }} XOF</td>
              <td>
                @if($d->is_active)
                  <span class="badge text-bg-success">Actif</span>
                @else
                  <span class="badge text-bg-secondary">Inactif</span>
                @endif
              </td>
              <td class="text-end">
                <form method="post" action="{{ route('admin.doctors.toggle',$d) }}">
                  @csrf @method('PATCH')
                  <button class="btn btn-sm {{ $d->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}">
                    {{ $d->is_active ? 'Désactiver' : 'Activer' }}
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="7" class="text-center text-muted py-4">Aucun médecin</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="card-footer">
      {{ $doctors->withQueryString()->links() }}
    </div>
  </div>
</div>
@endsection