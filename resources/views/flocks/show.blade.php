@extends('layouts.app')
@section('title', 'Bande ' . $flock->code)
@section('content')
@php $rate = $flock->mortalityRate(); $vaccines = \App\Models\Input::where('category', 'vaccine')->orderBy('name')->get(); @endphp
<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h1 class="h3 mb-0">Bande {{ $flock->code }} <span class="badge bg-{{ $flock->isActive() ? 'primary' : 'secondary' }} fs-6">{{ $flock->isActive() ? 'Active' : 'Clôturée' }}</span></h1>
        <div class="text-muted">{{ $flock->breed }} · {{ $flock->building->name }} · mise en place le {{ $flock->start_date->format('d/m/Y') }} (J+{{ $flock->age_in_days }})</div>
    </div>
    @can('update', $flock)
        @if($flock->isActive())
            <form method="POST" action="{{ route('flocks.close', $flock) }}" onsubmit="return confirm('Clôturer cette bande ?')">@csrf<button class="btn btn-outline-secondary">Clôturer</button></form>
        @endif
    @endcan
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card"><div class="card-body"><div class="small text-muted">Effectif actuel</div><div class="fs-4 fw-bold">{{ number_format($flock->current_count, 0, ',', ' ') }}</div><small>sur {{ number_format($flock->initial_count, 0, ',', ' ') }}</small></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body"><div class="small text-muted">Mortalité cumulée</div><div class="fs-4 fw-bold text-{{ $rate >= (float) $flock->mortality_alert_threshold ? 'danger' : 'success' }}">{{ number_format($rate, 2, ',', ' ') }} %</div><small>seuil d'alerte {{ $flock->mortality_alert_threshold }} %</small></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body"><div class="small text-muted">Programme vaccinal</div><div class="fw-bold">{{ $flock->program?->name ?? '—' }}</div></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body"><div class="small text-muted">Fin prévisionnelle</div><div class="fw-bold">{{ $flock->expected_end_date?->format('d/m/Y') ?? '—' }}</div></div></div></div>
</div>

<div class="card mb-4"><div class="card-header">💉 Calendrier de vaccination</div>
<div class="table-responsive"><table class="table mb-0 align-middle">
    <thead><tr><th>Âge</th><th>Vaccin</th><th>Échéance</th><th>Statut</th><th style="min-width:260px">Action</th></tr></thead>
    <tbody>
    @forelse($vaccinations as $v)
        <tr>
            <td>J+{{ $flock->start_date->diffInDays($v->due_date) }}</td>
            <td>{{ $v->vaccine_name }}</td>
            <td>{{ $v->due_date->format('d/m/Y') }}</td>
            <td><span class="badge bg-{{ $v->statusColor() }}">{{ $v->statusLabel() }}</span></td>
            <td>@include('vaccinations._perform', ['vaccination' => $v->setRelation('flock', $flock), 'vaccines' => $vaccines])</td>
        </tr>
    @empty
        <tr><td colspan="5" class="text-muted">Aucun calendrier (bande créée sans programme).</td></tr>
    @endforelse
    </tbody>
</table></div></div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card h-100"><div class="card-header">☠ Mortalité</div><div class="card-body">
            @if($flock->isActive())
            <form method="POST" action="{{ route('mortalities.store', $flock) }}" class="row g-2 mb-3">@csrf
                <div class="col-4"><input type="date" name="date" value="{{ today()->toDateString() }}" class="form-control form-control-sm" required></div>
                <div class="col-3"><input type="number" min="1" name="count" class="form-control form-control-sm" placeholder="Nombre" required></div>
                <div class="col-3"><input name="cause" class="form-control form-control-sm" placeholder="Cause"></div>
                <div class="col-2"><button class="btn btn-sm btn-danger w-100">Ajouter</button></div>
            </form>
            @endif
            <table class="table table-sm mb-0"><tbody>
            @forelse($mortalities as $m)<tr><td>{{ $m->date->format('d/m/Y') }}</td><td>{{ $m->count }}</td><td>{{ $m->cause }}</td></tr>
            @empty<tr><td class="text-muted">Aucune mortalité enregistrée.</td></tr>@endforelse
            </tbody></table>
        </div></div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100"><div class="card-header">🥚 Production</div><div class="card-body">
            <form method="POST" action="{{ route('productions.store', $flock) }}" class="row g-2 mb-3">@csrf
                <div class="col-4"><input type="date" name="date" value="{{ today()->toDateString() }}" class="form-control form-control-sm" required></div>
                <div class="col-4"><select name="kind" class="form-select form-select-sm">@foreach(\App\Models\Production::KINDS as $k => $l)<option value="{{ $k }}">{{ $l }}</option>@endforeach</select></div>
                <div class="col-2"><input type="number" step="0.01" name="quantity" class="form-control form-control-sm" placeholder="Qté" required></div>
                <div class="col-2"><button class="btn btn-sm btn-success w-100">Ajouter</button></div>
            </form>
            <table class="table table-sm mb-0"><tbody>
            @forelse($productions as $p)<tr><td>{{ $p->date->format('d/m/Y') }}</td><td>{{ \App\Models\Production::KINDS[$p->kind] }}</td><td>{{ number_format($p->quantity, 0, ',', ' ') }}</td></tr>
            @empty<tr><td class="text-muted">Aucune production enregistrée.</td></tr>@endforelse
            </tbody></table>
        </div></div>
    </div>
    <div class="col-12">
        <div class="card"><div class="card-header">Dernières activités</div>
        <table class="table table-sm mb-0"><tbody>
        @forelse($activities as $a)<tr><td>{{ $a->performed_at->format('d/m/Y') }}</td><td>{{ $a->typeLabel() }}</td><td>{{ $a->description }}</td><td>{{ $a->user?->name }}</td></tr>
        @empty<tr><td class="text-muted">Aucune activité.</td></tr>@endforelse
        </tbody></table></div>
    </div>
</div>
@endsection
