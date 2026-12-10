@extends('layouts.app')
@section('title', 'Bandes')
@section('content')
@php
    $sortLink = fn ($col) => route('flocks.index', array_merge(request()->query(), ['sort' => $col, 'dir' => request('sort') === $col && request('dir') === 'asc' ? 'desc' : 'asc']));
@endphp
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Bandes de volailles</h1>
    @can('create', \App\Models\Flock::class)
        <a href="{{ route('flocks.create') }}" class="btn btn-success">+ Nouvelle bande</a>
    @endcan
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-5"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Rechercher (code, race)"></div>
    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="">Tous les statuts</option>
            <option value="active" @selected(request('status') === 'active')>Actives</option>
            <option value="closed" @selected(request('status') === 'closed')>Clôturées</option>
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-outline-secondary w-100">Filtrer</button></div>
</form>

<div class="card"><div class="table-responsive">
<table class="table table-hover mb-0 align-middle">
    <thead><tr>
        <th><a href="{{ $sortLink('code') }}">Code</a></th><th>Bâtiment</th>
        <th><a href="{{ $sortLink('start_date') }}">Mise en place</a></th><th>Âge</th>
        <th><a href="{{ $sortLink('current_count') }}">Effectif</a></th><th>Mortalité</th><th>Statut</th>
    </tr></thead>
    <tbody>
    @forelse($flocks as $f)
        @php $rate = $f->mortalityRate(); @endphp
        <tr>
            <td><a href="{{ route('flocks.show', $f) }}" class="fw-bold">{{ $f->code }}</a><br><small class="text-muted">{{ $f->breed }}</small></td>
            <td>{{ $f->building->name }}</td>
            <td>{{ $f->start_date->format('d/m/Y') }}</td>
            <td>J+{{ $f->age_in_days }}</td>
            <td>{{ number_format($f->current_count, 0, ',', ' ') }} / {{ number_format($f->initial_count, 0, ',', ' ') }}</td>
            <td><span class="badge bg-{{ $rate >= (float) $f->mortality_alert_threshold ? 'danger' : 'success' }}">{{ number_format($rate, 2, ',', ' ') }} %</span></td>
            <td><span class="badge bg-{{ $f->isActive() ? 'primary' : 'secondary' }}">{{ $f->isActive() ? 'Active' : 'Clôturée' }}</span></td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted py-4">Aucune bande.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $flocks->links() }}</div>
@endsection
