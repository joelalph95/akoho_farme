@extends('layouts.app')
@section('title', 'Nouvelle bande')
@section('content')
<h1 class="h3 mb-3">Nouvelle bande</h1>
<div class="card"><div class="card-body">
<form method="POST" action="{{ route('flocks.store') }}" class="row g-3">
    @csrf
    <div class="col-md-4"><label class="form-label">Code *</label><input name="code" value="{{ old('code') }}" class="form-control" required></div>
    <div class="col-md-4"><label class="form-label">Race / souche *</label><input name="breed" value="{{ old('breed', 'Cobb 500') }}" class="form-control" required></div>
    <div class="col-md-4"><label class="form-label">Production *</label>
        <select name="purpose" class="form-select">
            @foreach(\App\Models\Flock::PURPOSES as $k => $l)<option value="{{ $k }}" @selected(old('purpose') === $k)>{{ $l }}</option>@endforeach
        </select></div>
    <div class="col-md-4"><label class="form-label">Bâtiment *</label>
        <select name="building_id" class="form-select" required>
            @foreach($buildings as $b)<option value="{{ $b->id }}" @selected(old('building_id') == $b->id)>{{ $b->code }} — {{ $b->name }} (capacité {{ $b->capacity }})</option>@endforeach
        </select></div>
    <div class="col-md-4"><label class="form-label">Effectif initial *</label><input type="number" min="1" name="initial_count" value="{{ old('initial_count') }}" class="form-control" required></div>
    <div class="col-md-4"><label class="form-label">Seuil d'alerte mortalité (%) *</label><input type="number" step="0.1" name="mortality_alert_threshold" value="{{ old('mortality_alert_threshold', 5) }}" class="form-control" required></div>
    <div class="col-md-4"><label class="form-label">Date de mise en place (J0) *</label><input type="date" name="start_date" value="{{ old('start_date', today()->toDateString()) }}" class="form-control" required></div>
    <div class="col-md-4"><label class="form-label">Fin prévisionnelle</label><input type="date" name="expected_end_date" value="{{ old('expected_end_date') }}" class="form-control"></div>
    <div class="col-md-4"><label class="form-label">Programme de vaccination</label>
        <select name="vaccination_program_id" class="form-select">
            <option value="">— aucun —</option>
            @foreach($programs as $p)<option value="{{ $p->id }}" @selected(old('vaccination_program_id') == $p->id)>{{ $p->name }}</option>@endforeach
        </select>
        <div class="form-text">Le calendrier est généré automatiquement : échéance = J0 + âge de chaque étape.</div></div>
    <div class="col-12"><label class="form-label">Notes</label><textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea></div>
    <div class="col-12"><button class="btn btn-success">Créer la bande</button> <a href="{{ route('flocks.index') }}" class="btn btn-link">Annuler</a></div>
</form>
</div></div>
@endsection
