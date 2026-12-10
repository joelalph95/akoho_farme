@extends('layouts.app')
@section('title', $program->name)
@section('content')
<h1 class="h3">{{ $program->name }}</h1>
<p class="text-muted">{{ $program->description }} @if($program->validated_by) · Validé par {{ $program->validated_by }} @endif</p>
<div class="row g-3">
    <div class="col-lg-8"><div class="card"><table class="table mb-0">
        <thead><tr><th>Âge</th><th>Vaccin</th><th>Produit en stock</th><th>Notes</th></tr></thead>
        <tbody>
        @forelse($program->steps as $s)
            <tr><td>J+{{ $s->age_days }}</td><td>{{ $s->vaccine_name }}</td><td>{{ $s->input?->name ?? '—' }}</td><td>{{ $s->notes }}</td></tr>
        @empty<tr><td colspan="4" class="text-muted">Aucune étape.</td></tr>@endforelse
        </tbody></table></div></div>
    @can('update', $program)
    <div class="col-lg-4"><div class="card"><div class="card-header">Ajouter une étape</div><div class="card-body">
        <form method="POST" action="{{ route('programs.steps.store', $program) }}">@csrf
            <div class="mb-2"><input type="number" min="0" max="400" name="age_days" class="form-control" placeholder="Âge en jours *" required></div>
            <div class="mb-2"><input name="vaccine_name" class="form-control" placeholder="Vaccin / maladie *" required></div>
            <div class="mb-2"><select name="input_id" class="form-select"><option value="">Produit en stock (facultatif)</option>
                @foreach($vaccines as $v)<option value="{{ $v->id }}">{{ $v->name }}</option>@endforeach</select></div>
            <div class="mb-2"><input name="notes" class="form-control" placeholder="Notes"></div>
            <button class="btn btn-success w-100">Ajouter</button>
        </form></div></div></div>
    @endcan
</div>
<a href="{{ route('programs.index') }}" class="btn btn-link mt-3">← Retour</a>
@endsection
