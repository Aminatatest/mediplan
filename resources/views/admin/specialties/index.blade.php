@extends('layouts.app')
@section('content')
<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="mb-0">Spécialités</h1>
    <a class="btn btn-primary" href="{{ route('admin.specialties.create') }}">Nouvelle spécialité</a>
  </div>

  @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

  <div class="card">
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead><tr><th>#</th><th>Nom</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
          @forelse($specialties as $s)
            <tr>
              <td>{{ $s->id }}</td>
              <td>{{ $s->name }}</td>
              <td class="text-end">
                <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.specialties.edit',$s) }}">Éditer</a>
                <form method="post" action="{{ route('admin.specialties.destroy',$s) }}" class="d-inline">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Supprimer ?')">Supprimer</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="3" class="text-center text-muted py-4">Aucune spécialité</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="card-footer">
      {{ $specialties->links() }}
    </div>
  </div>
</div>
@endsection