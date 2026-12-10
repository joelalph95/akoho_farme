<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Tableau de bord') · AviGest</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
@auth
<nav class="navbar navbar-expand-lg navbar-dark bg-success mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">🐔 AviGest</a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto">
                @if(auth()->user()->isAdmin())
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.users.index') }}">Comptes</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.farms.index') }}">Exploitations</a></li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Tableau de bord</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('flocks.index') }}">Bandes</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('vaccinations.index') }}">Vaccinations</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('programs.index') }}">Programmes</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('inputs.index') }}">Intrants</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('stock.index') }}">Stock</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('activities.index') }}">Activités</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('buildings.index') }}">Bâtiments</a></li>
                    {{-- Affichage seulement : la vraie protection est côté serveur (middleware + Policy) --}}
                    @can('viewAny', \App\Models\Expense::class)
                        <li class="nav-item"><a class="nav-link" href="{{ route('finance.expenses.index') }}">Finances</a></li>
                    @endcan
                @endif
            </ul>
            <div class="d-flex align-items-center gap-3 text-white">
                <a href="{{ route('notifications.index') }}" class="text-white text-decoration-none">
                    🔔 <span class="badge bg-danger">{{ auth()->user()->unreadNotifications()->count() }}</span>
                </a>
                <small>{{ auth()->user()->name }}<br><span class="opacity-75">{{ auth()->user()->roleLabel() }}</span></small>
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button class="btn btn-sm btn-outline-light">Déconnexion</button>
                </form>
            </div>
        </div>
    </div>
</nav>
@endauth

<main class="container pb-5">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger mb-3">
            <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif
    @yield('content')
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
