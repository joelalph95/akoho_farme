@extends('layouts.app')
@section('title', 'Activités')
@section('content')
@php
    $sortLink = fn ($col) => route('activities.index', array_merge(request()->query(), ['sort' => $col, 'dir' => request('sort') === $col && request('dir') === 'asc' ? 'desc' : 'asc']));
@endphp
<h1 class="h3 mb-3">Activités techniques</h1>

@can('create', \App\Models\Activity::class)
<div class="card mb-4"><div class="card-header">Nouvelle activité</div><div class="card-body">
<form method="POST" action="{{ route('activities.store') }}" class="row g-2">@csrf
    <div class="col-md-2"><select name="flock_id" class="form-select" required><option value="">Bande…</option>@foreach($flocks as $f)<option value="{{ $f->id }}">{{ $f->code }}</option>@endforeach</select></div>
    <div class="col-md-2"><select name="type" class="form-select">@foreach(\App\Models\Activity::TYPES as $k => $l)<option value="{{ $k }}">{{ $l }}</option>@endforeach</select></div>
    <div class="col-md-2"><input type="date" name="performed_at" value="{{ today()->toDateString() }}" class="form-control" required></div>
    <div class="col-md-2"><input type="number" step="0.01" min="0" name="cost" class="form-control" placeholder="Coût"></div>
    <div class="col-md-3"><input name="description" class="form-control" placeholder="Description"></div>
    <div class="col-md-1"><button class="btn btn-success w-100">+</button></div>
</form></div></div>
@endcan

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-2"><select name="flock_id" class="form-select"><option value="">Bande</option>@foreach($flocks as $f)<option value="{{ $f->id }}" @selected(request('flock_id') == $f->id)>{{ $f->code }}</option>@endforeach</select></div>
    <div class="col-md-2"><select name="type" class="form-select"><option value="">Type</option>@foreach(\App\Models\Activity::TYPES as $k => $l)<option value="{{ $k }}" @selected(request('type') === $k)>{{ $l }}</option>@endforeach</select></div>
    <div class="col-md-2"><select name="user_id" class="form-select"><option value="">Utilisateur</option>@foreach($users as $u)<option value="{{ $u->id }}" @selected(request('user_id') == $u->id)>{{ $u->name }}</option>@endforeach</select></div>
    <div class="col-md-2"><input type="date" name="from" value="{{ request('from') }}" class="form-control"></div>
    <div class="col-md-2"><input type="date" name="to" value="{{ request('to') }}" class="form-control"></div>
    <div class="col-md-2"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Recherche"></div>
    <div class="col-12"><button class="btn btn-outline-secondary">Filtrer</button> <a href="{{ route('activities.index') }}" class="btn btn-link">Réinitialiser</a></div>
</form>

<div class="card"><div class="table-responsive"><table class="table table-sm align-middle mb-0">
    <thead><tr><th><a href="{{ $sortLink('performed_at') }}">Date</a></th><th>Bande</th><th>Type</th><th>Description</th><th class="text-end"><a href="{{ $sortLink('cost') }}">Coût</a></th><th>Par</th></tr></thead>
    <tbody>
    @forelse($activities as $a)
        <tr><td>{{ $a->performed_at->format('d/m/Y') }}</td><td>{{ $a->flock->code }}</td><td>{{ $a->typeLabel() }}</td><td>{{ $a->description }}</td>
            <td class="text-end">{{ \App\Support\Format::money($a->cost) }}</td><td>{{ $a->user?->name }}</td></tr>
    @empty<tr><td colspan="6" class="text-center text-muted py-3">Aucune activité.</td></tr>@endforelse
    </tbody></table></div></div>
<div class="mt-3">{{ $activities->links() }}</div>
@endsection
