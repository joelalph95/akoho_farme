@extends('layouts.app')
@section('title', 'Dépenses')
@section('content')
<h1 class="h3 mb-3">Finances</h1>
@include('finance._tabs')

@if(count($marginByFlock))
<div class="card mb-4"><div class="card-header">Marge par bande (campagne)</div><table class="table table-sm mb-0">
    <thead><tr><th>Bande</th><th class="text-end">Dépenses</th><th class="text-end">Recettes</th><th class="text-end">Marge</th></tr></thead><tbody>
    @foreach($marginByFlock as $flockId => $row)
        <tr><td>{{ $flocks->firstWhere('id', $flockId)?->code ?? '#'.$flockId }}</td>
            <td class="text-end">{{ \App\Support\Format::money($row['expenses']) }}</td><td class="text-end">{{ \App\Support\Format::money($row['revenues']) }}</td>
            <td class="text-end fw-bold {{ $row['margin'] >= 0 ? 'text-success' : 'text-danger' }}">{{ \App\Support\Format::money($row['margin']) }}</td></tr>
    @endforeach</tbody></table></div>
@endif

<div class="card mb-4"><div class="card-header">Nouvelle dépense</div><div class="card-body">
<form method="POST" action="{{ route('finance.expenses.store') }}" class="row g-2">@csrf
    <div class="col-md-2"><select name="category" class="form-select">@foreach(\App\Models\Expense::CATEGORIES as $k => $l)<option value="{{ $k }}">{{ $l }}</option>@endforeach</select></div>
    <div class="col-md-2"><input type="number" step="0.01" min="0.01" name="amount" class="form-control" placeholder="Montant *" required></div>
    <div class="col-md-2"><input type="date" name="date" value="{{ today()->toDateString() }}" class="form-control" required></div>
    <div class="col-md-2"><select name="flock_id" class="form-select"><option value="">Bande (facultatif)</option>@foreach($flocks as $f)<option value="{{ $f->id }}">{{ $f->code }}</option>@endforeach</select></div>
    <div class="col-md-3"><input name="description" class="form-control" placeholder="Description"></div>
    <div class="col-md-1"><button class="btn btn-success w-100">+</button></div>
</form></div></div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-3"><select name="category" class="form-select"><option value="">Toutes catégories</option>@foreach(\App\Models\Expense::CATEGORIES as $k => $l)<option value="{{ $k }}" @selected(request('category') === $k)>{{ $l }}</option>@endforeach</select></div>
    <div class="col-md-3"><select name="flock_id" class="form-select"><option value="">Toutes bandes</option>@foreach($flocks as $f)<option value="{{ $f->id }}" @selected(request('flock_id') == $f->id)>{{ $f->code }}</option>@endforeach</select></div>
    <div class="col-md-2"><button class="btn btn-outline-secondary w-100">Filtrer</button></div>
</form>
<div class="card"><table class="table table-sm mb-0">
    <thead><tr><th>Date</th><th>Catégorie</th><th>Bande</th><th>Description</th><th class="text-end">Montant</th></tr></thead><tbody>
    @forelse($expenses as $e)
        <tr><td>{{ $e->date->format('d/m/Y') }}</td><td>{{ \App\Models\Expense::CATEGORIES[$e->category] ?? $e->category }}</td><td>{{ $e->flock?->code }}</td><td>{{ $e->description }}</td><td class="text-end">{{ \App\Support\Format::money($e->amount) }}</td></tr>
    @empty<tr><td colspan="5" class="text-muted text-center py-3">Aucune dépense.</td></tr>@endforelse
    </tbody></table></div>
<div class="mt-3">{{ $expenses->links() }}</div>
@endsection
