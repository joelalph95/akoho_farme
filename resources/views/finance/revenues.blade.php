@extends('layouts.app')
@section('title', 'Recettes')
@section('content')
<h1 class="h3 mb-3">Finances</h1>
@include('finance._tabs')
<div class="card mb-4"><div class="card-header">Nouvelle recette</div><div class="card-body">
<form method="POST" action="{{ route('finance.revenues.store') }}" class="row g-2">@csrf
    <div class="col-md-2"><select name="category" class="form-select">@foreach(\App\Models\Revenue::CATEGORIES as $k => $l)<option value="{{ $k }}">{{ $l }}</option>@endforeach</select></div>
    <div class="col-md-2"><input type="number" step="0.01" min="0.01" name="amount" class="form-control" placeholder="Montant *" required></div>
    <div class="col-md-2"><input type="date" name="date" value="{{ today()->toDateString() }}" class="form-control" required></div>
    <div class="col-md-2"><select name="flock_id" class="form-select"><option value="">Bande (facultatif)</option>@foreach($flocks as $f)<option value="{{ $f->id }}">{{ $f->code }}</option>@endforeach</select></div>
    <div class="col-md-3"><input name="description" class="form-control" placeholder="Description"></div>
    <div class="col-md-1"><button class="btn btn-success w-100">+</button></div>
</form></div></div>
<div class="card"><table class="table table-sm mb-0">
    <thead><tr><th>Date</th><th>Catégorie</th><th>Bande</th><th>Description</th><th class="text-end">Montant</th></tr></thead><tbody>
    @forelse($revenues as $r)
        <tr><td>{{ $r->date->format('d/m/Y') }}</td><td>{{ \App\Models\Revenue::CATEGORIES[$r->category] ?? $r->category }}</td><td>{{ $r->flock?->code }}</td><td>{{ $r->description }}</td><td class="text-end">{{ \App\Support\Format::money($r->amount) }}</td></tr>
    @empty<tr><td colspan="5" class="text-muted text-center py-3">Aucune recette.</td></tr>@endforelse
    </tbody></table></div>
<div class="mt-3">{{ $revenues->links() }}</div>
@endsection
