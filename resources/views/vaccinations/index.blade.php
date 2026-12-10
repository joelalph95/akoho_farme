@extends('layouts.app')
@section('title', 'Vaccinations')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Vaccinations</h1>
    @can('create', \App\Models\Vaccination::class)
        <form method="POST" action="{{ route('vaccinations.check') }}">@csrf
            <button class="btn btn-outline-warning">Contrôler les retards (job)</button>
        </form>
    @endcan
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-3"><select name="flock_id" class="form-select"><option value="">Toutes les bandes</option>
        @foreach($flocks as $f)<option value="{{ $f->id }}" @selected(request('flock_id') == $f->id)>{{ $f->code }}</option>@endforeach</select></div>
    <div class="col-md-2"><select name="status" class="form-select"><option value="">Tous statuts</option>
        @foreach(['overdue' => 'En retard', 'upcoming' => 'À venir (7 j)', 'pending' => 'Planifiées', 'done' => 'Réalisées'] as $k => $l)
            <option value="{{ $k }}" @selected(request('status') === $k)>{{ $l }}</option>@endforeach</select></div>
    <div class="col-md-2"><input type="date" name="from" value="{{ request('from') }}" class="form-control" title="Échéance à partir du"></div>
    <div class="col-md-2"><input type="date" name="to" value="{{ request('to') }}" class="form-control" title="Échéance jusqu'au"></div>
    <div class="col-md-1"><select name="dir" class="form-select"><option value="asc">↑</option><option value="desc" @selected(request('dir') === 'desc')>↓</option></select></div>
    <div class="col-md-2"><button class="btn btn-outline-secondary w-100">Filtrer</button></div>
</form>

<div class="card"><div class="table-responsive"><table class="table align-middle mb-0">
    <thead><tr><th>Bande</th><th>Vaccin</th><th>Échéance</th><th>Statut</th><th style="min-width:260px">Action</th></tr></thead>
    <tbody>
    @forelse($vaccinations as $v)
        <tr>
            <td><a href="{{ route('flocks.show', $v->flock) }}">{{ $v->flock->code }}</a></td>
            <td>{{ $v->vaccine_name }}</td>
            <td>{{ $v->due_date->format('d/m/Y') }}</td>
            <td><span class="badge bg-{{ $v->statusColor() }}">{{ $v->statusLabel() }}</span></td>
            <td>@include('vaccinations._perform', ['vaccination' => $v])</td>
        </tr>
    @empty
        <tr><td colspan="5" class="text-center text-muted py-4">Aucune vaccination.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $vaccinations->links() }}</div>
@endsection
