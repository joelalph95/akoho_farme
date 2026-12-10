<ul class="nav nav-tabs mb-3">
    <li class="nav-item"><a class="nav-link {{ request()->routeIs('finance.expenses.*') ? 'active' : '' }}" href="{{ route('finance.expenses.index') }}">Dépenses</a></li>
    <li class="nav-item"><a class="nav-link {{ request()->routeIs('finance.revenues.*') ? 'active' : '' }}" href="{{ route('finance.revenues.index') }}">Recettes</a></li>
</ul>
<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card"><div class="card-body"><div class="small text-muted">Dépenses</div><div class="fs-5 fw-bold text-danger">{{ \App\Support\Format::money($totals['expenses']) }}</div></div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body"><div class="small text-muted">Recettes</div><div class="fs-5 fw-bold text-success">{{ \App\Support\Format::money($totals['revenues']) }}</div></div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body"><div class="small text-muted">Marge simplifiée</div><div class="fs-5 fw-bold {{ $totals['margin'] >= 0 ? 'text-success' : 'text-danger' }}">{{ \App\Support\Format::money($totals['margin']) }}</div></div></div></div>
</div>
