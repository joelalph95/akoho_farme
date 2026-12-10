@extends('layouts.app')
@section('title', 'Tableau de bord')
@section('content')
@use('App\Support\Format')
<h1 class="h3 mb-4">Tableau de bord — {{ auth()->user()->farm->name }}</h1>

<div class="row g-3 mb-4">
    @php
        $cards = [
            ['Bandes actives', $stats['active_flocks'], 'primary'],
            ['Sujets vivants', number_format($stats['live_birds'], 0, ',', ' '), 'primary'],
            ['Bâtiments', $stats['buildings'], 'secondary'],
            ['Stocks critiques', $stats['critical_stocks'], $stats['critical_stocks'] ? 'danger' : 'success'],
            ['Vaccinations en retard', $stats['overdue_vaccinations'], $stats['overdue_vaccinations'] ? 'danger' : 'success'],
            ['Vaccinations (7 jours)', $stats['upcoming_vaccinations'], 'warning'],
        ];
    @endphp
    @foreach($cards as [$label, $value, $color])
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card border-{{ $color }} h-100"><div class="card-body text-center">
                <div class="fs-3 fw-bold text-{{ $color }}">{{ $value }}</div>
                <div class="small text-muted">{{ $label }}</div>
            </div></div>
        </div>
    @endforeach
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card h-100"><div class="card-body">
        <div class="small text-muted">Taux de mortalité (bandes actives)</div>
        <div class="fs-4 fw-bold">{{ number_format($stats['mortality_rate'], 2, ',', ' ') }} %</div>
    </div></div></div>
    <div class="col-md-4"><div class="card h-100"><div class="card-body">
        <div class="small text-muted">Conformité vaccinale (faites à temps)</div>
        <div class="fs-4 fw-bold">{{ $stats['vaccination_compliance'] !== null ? number_format($stats['vaccination_compliance'], 1, ',', ' ') . ' %' : '—' }}</div>
    </div></div></div>
    @can('viewAny', \App\Models\Expense::class)
    <div class="col-md-4"><div class="card h-100"><div class="card-body">
        <div class="small text-muted">Coût par sujet vivant</div>
        <div class="fs-4 fw-bold">{{ Format::money($stats['cost_per_bird']) }}</div>
    </div></div></div>
    @endcan
</div>

@can('viewAny', \App\Models\Expense::class)
<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card"><div class="card-body"><div class="small text-muted">Dépenses</div><div class="fs-5 fw-bold text-danger">{{ Format::money($stats['expenses']) }}</div></div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body"><div class="small text-muted">Recettes</div><div class="fs-5 fw-bold text-success">{{ Format::money($stats['revenues']) }}</div></div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body"><div class="small text-muted">Marge simplifiée (recettes − dépenses)</div><div class="fs-5 fw-bold {{ $stats['margin'] >= 0 ? 'text-success' : 'text-danger' }}">{{ Format::money($stats['margin']) }}</div></div></div></div>
</div>
@endcan

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card h-100"><div class="card-header bg-danger text-white">⚠ Alertes</div>
        <ul class="list-group list-group-flush">
            @forelse($criticalInputs as $input)
                <li class="list-group-item">Stock critique : <strong>{{ $input->name }}</strong> — {{ $input->quantity_available }} {{ $input->unit }} (seuil {{ $input->min_threshold }})</li>
            @empty
            @endforelse
            @foreach($lateVaccinations as $v)
                <li class="list-group-item">Vaccination en retard : <strong>{{ $v->vaccine_name }}</strong> — bande {{ $v->flock->code }} (échéance {{ $v->due_date->format('d/m/Y') }})</li>
            @endforeach
            @if($criticalInputs->isEmpty() && $lateVaccinations->isEmpty())
                <li class="list-group-item text-muted">Aucune alerte 🎉</li>
            @endif
        </ul></div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100"><div class="card-header bg-warning">💉 Vaccinations à venir (7 jours)</div>
        <ul class="list-group list-group-flush">
            @forelse($upcomingVaccinations as $v)
                <li class="list-group-item d-flex justify-content-between">
                    <span>{{ $v->vaccine_name }} — bande {{ $v->flock->code }}</span>
                    <span class="text-muted">{{ $v->due_date->format('d/m/Y') }}</span>
                </li>
            @empty
                <li class="list-group-item text-muted">Aucune vaccination prévue.</li>
            @endforelse
        </ul></div>
    </div>
    <div class="col-12">
        <div class="card"><div class="card-header">Activités récentes</div>
        <table class="table table-sm mb-0">
            <thead><tr><th>Date</th><th>Bande</th><th>Type</th><th>Description</th><th>Par</th></tr></thead>
            <tbody>
            @forelse($recentActivities as $a)
                <tr><td>{{ $a->performed_at->format('d/m/Y') }}</td><td>{{ $a->flock->code }}</td><td>{{ $a->typeLabel() }}</td><td>{{ $a->description }}</td><td>{{ $a->user?->name }}</td></tr>
            @empty
                <tr><td colspan="5" class="text-muted">Aucune activité.</td></tr>
            @endforelse
            </tbody>
        </table></div>
    </div>
</div>
@endsection
