@extends('layouts.app')
@section('title', 'Intrants')
@section('content')
<h1 class="h3 mb-3">Intrants et niveaux de stock</h1>
<div class="row g-3">
    <div class="col-lg-8"><div class="card"><table class="table mb-0 align-middle">
        <thead><tr><th>Intrant</th><th>Catégorie</th><th class="text-end">Disponible</th><th class="text-end">Seuil</th><th></th></tr></thead>
        <tbody>
        @forelse($inputs as $i)
            <tr class="{{ $i->isCritical() ? 'table-danger' : '' }}">
                <td class="fw-bold">{{ $i->name }}</td><td>{{ $i->categoryLabel() }}</td>
                <td class="text-end">{{ rtrim(rtrim($i->quantity_available, '0'), '.') ?: '0' }} {{ $i->unit }}</td>
                <td class="text-end">{{ rtrim(rtrim($i->min_threshold, '0'), '.') ?: '0' }}</td>
                <td>@if($i->isCritical())<span class="badge bg-danger">Critique</span>@else<span class="badge bg-success">OK</span>@endif</td>
            </tr>
        @empty<tr><td colspan="5" class="text-muted">Aucun intrant.</td></tr>@endforelse
        </tbody></table></div>
        <a href="{{ route('stock.index') }}" class="btn btn-link">Voir / saisir les mouvements de stock →</a></div>
    @can('create', \App\Models\Input::class)
    <div class="col-lg-4"><div class="card"><div class="card-header">Nouvel intrant</div><div class="card-body">
        <form method="POST" action="{{ route('inputs.store') }}">@csrf
            <div class="mb-2"><input name="name" class="form-control" placeholder="Nom *" required></div>
            <div class="mb-2"><select name="category" class="form-select">@foreach(\App\Models\Input::CATEGORIES as $k => $l)<option value="{{ $k }}">{{ $l }}</option>@endforeach</select></div>
            <div class="row g-2 mb-2"><div class="col-6"><input name="unit" class="form-control" placeholder="Unité (kg, dose…) *" required></div>
                <div class="col-6"><input type="number" step="0.01" min="0" name="min_threshold" class="form-control" placeholder="Seuil min *" required></div></div>
            <div class="row g-2 mb-2"><div class="col-6"><input type="number" step="0.01" min="0" name="initial_quantity" class="form-control" placeholder="Stock initial"></div>
                <div class="col-6"><input type="number" step="0.01" min="0" name="unit_cost" class="form-control" placeholder="Coût unitaire"></div></div>
            <button class="btn btn-success w-100">Créer</button>
        </form></div></div></div>
    @endcan
</div>
@endsection
