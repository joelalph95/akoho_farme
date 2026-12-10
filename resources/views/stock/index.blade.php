@extends('layouts.app')
@section('title', 'Mouvements de stock')
@section('content')
<h1 class="h3 mb-3">Mouvements de stock</h1>
@php $isManager = auth()->user()->isManager(); @endphp
<div class="card mb-4"><div class="card-header">Nouveau mouvement</div><div class="card-body">
<form method="POST" action="{{ route('stock.store') }}" class="row g-2">@csrf
    <div class="col-md-3"><select name="input_id" class="form-select" required><option value="">Intrant…</option>
        @foreach($inputs as $i)<option value="{{ $i->id }}" @selected(old('input_id') == $i->id)>{{ $i->name }} ({{ $i->quantity_available }} {{ $i->unit }})</option>@endforeach</select></div>
    <div class="col-md-2"><select name="type" class="form-select" required>
        <option value="consumption">Consommation</option>
        @if($isManager)<option value="entry">Entrée</option><option value="exit">Sortie</option><option value="adjustment">Ajustement (nouveau stock)</option>@endif</select></div>
    <div class="col-md-2"><input type="number" step="0.01" name="quantity" value="{{ old('quantity') }}" class="form-control" placeholder="Quantité *" required></div>
    <div class="col-md-2"><select name="flock_id" class="form-select"><option value="">Bande (facultatif)</option>
        @foreach($flocks as $f)<option value="{{ $f->id }}">{{ $f->code }}</option>@endforeach</select></div>
    @if($isManager)<div class="col-md-2"><input type="number" step="0.01" name="total_cost" class="form-control" placeholder="Coût total (entrée)"></div>@endif
    <div class="col-md-8"><input name="note" class="form-control" placeholder="Note"></div>
    <div class="col-md-2"><button class="btn btn-success w-100">Enregistrer</button></div>
</form>
<div class="form-text mt-2">Le stock ne peut jamais devenir négatif : l'opération est refusée et rien n'est enregistré.</div>
</div></div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-4"><select name="input_id" class="form-select"><option value="">Tous les intrants</option>
        @foreach($inputs as $i)<option value="{{ $i->id }}" @selected(request('input_id') == $i->id)>{{ $i->name }}</option>@endforeach</select></div>
    <div class="col-md-3"><select name="type" class="form-select"><option value="">Tous les types</option>
        @foreach(\App\Models\StockMovement::TYPES as $k => $l)<option value="{{ $k }}" @selected(request('type') === $k)>{{ $l }}</option>@endforeach</select></div>
    <div class="col-md-2"><button class="btn btn-outline-secondary w-100">Filtrer</button></div>
</form>

<div class="card"><div class="table-responsive"><table class="table table-sm align-middle mb-0">
    <thead><tr><th>Date</th><th>Intrant</th><th>Type</th><th class="text-end">Variation</th><th class="text-end">Solde</th><th>Bande</th><th>Par</th><th>Note</th></tr></thead>
    <tbody>
    @forelse($movements as $m)
        <tr>
            <td>{{ $m->created_at->format('d/m/Y H:i') }}</td><td>{{ $m->input->name }}</td>
            <td>{{ \App\Models\StockMovement::TYPES[$m->type] ?? $m->type }}</td>
            <td class="text-end {{ $m->quantity_change >= 0 ? 'text-success' : 'text-danger' }}">{{ $m->quantity_change > 0 ? '+' : '' }}{{ $m->quantity_change }}</td>
            <td class="text-end">{{ $m->balance_after }}</td><td>{{ $m->flock?->code }}</td><td>{{ $m->user?->name }}</td><td>{{ $m->note }}</td>
        </tr>
    @empty<tr><td colspan="8" class="text-center text-muted py-3">Aucun mouvement.</td></tr>@endforelse
    </tbody></table></div></div>
<div class="mt-3">{{ $movements->links() }}</div>
@endsection
