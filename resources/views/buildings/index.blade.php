@extends('layouts.app')
@section('title', 'Bâtiments')
@section('content')
<h1 class="h3 mb-3">Bâtiments d'élevage</h1>
<div class="row g-3">
    <div class="col-lg-8"><div class="card"><table class="table mb-0 align-middle">
        <thead><tr><th>Code</th><th>Nom</th><th>Occupation</th><th>État</th></tr></thead>
        <tbody>
        @forelse($buildings as $b)
            @php $occ = $b->occupancy(); $pct = $b->capacity ? min(100, round($occ / $b->capacity * 100)) : 0; @endphp
            <tr>
                <td class="fw-bold">{{ $b->code }}</td><td>{{ $b->name }}<br><small class="text-muted">{{ $b->location }}</small></td>
                <td style="min-width:180px"><div class="progress" style="height:18px"><div class="progress-bar" style="width: {{ $pct }}%">{{ $occ }} / {{ $b->capacity }}</div></div></td>
                <td><span class="badge bg-{{ $b->status === 'active' ? 'success' : 'warning' }}">{{ $b->status === 'active' ? 'Actif' : 'Maintenance' }}</span></td>
            </tr>
        @empty<tr><td colspan="4" class="text-muted">Aucun bâtiment.</td></tr>@endforelse
        </tbody></table></div></div>
    @can('create', \App\Models\Building::class)
    <div class="col-lg-4"><div class="card"><div class="card-header">Nouveau bâtiment</div><div class="card-body">
        <form method="POST" action="{{ route('buildings.store') }}">@csrf
            <div class="mb-2"><input name="code" class="form-control" placeholder="Code *" required></div>
            <div class="mb-2"><input name="name" class="form-control" placeholder="Nom *" required></div>
            <div class="mb-2"><input type="number" min="1" name="capacity" class="form-control" placeholder="Capacité (sujets) *" required></div>
            <div class="mb-2"><input name="location" class="form-control" placeholder="Localisation"></div>
            <div class="mb-2"><select name="status" class="form-select"><option value="active">Actif</option><option value="maintenance">Maintenance</option></select></div>
            <button class="btn btn-success w-100">Ajouter</button>
        </form></div></div></div>
    @endcan
</div>
@endsection
