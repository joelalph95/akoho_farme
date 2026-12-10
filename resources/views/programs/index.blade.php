@extends('layouts.app')
@section('title', 'Programmes de vaccination')
@section('content')
<h1 class="h3 mb-3">Programmes de vaccination</h1>
<div class="alert alert-info">Un programme définit, pour chaque âge (en jours), le vaccin à administrer. Il est appliqué à une bande à sa création. <strong>Faites valider vos calendriers par un vétérinaire.</strong></div>
<div class="row g-3">
    <div class="col-lg-8"><div class="card"><table class="table mb-0">
        <thead><tr><th>Programme</th><th>Étapes</th><th>Validé par</th></tr></thead>
        <tbody>
        @forelse($programs as $p)
            <tr><td><a href="{{ route('programs.show', $p) }}">{{ $p->name }}</a></td><td>{{ $p->steps_count }}</td><td>{{ $p->validated_by ?? '—' }}</td></tr>
        @empty<tr><td colspan="3" class="text-muted">Aucun programme.</td></tr>@endforelse
        </tbody></table></div></div>
    @can('create', \App\Models\VaccinationProgram::class)
    <div class="col-lg-4"><div class="card"><div class="card-header">Nouveau programme</div><div class="card-body">
        <form method="POST" action="{{ route('programs.store') }}">@csrf
            <div class="mb-2"><input name="name" class="form-control" placeholder="Nom *" required></div>
            <div class="mb-2"><input name="validated_by" class="form-control" placeholder="Validé par (vétérinaire)"></div>
            <div class="mb-2"><textarea name="description" class="form-control" rows="2" placeholder="Description"></textarea></div>
            <button class="btn btn-success w-100">Créer</button>
        </form></div></div></div>
    @endcan
</div>
@endsection
