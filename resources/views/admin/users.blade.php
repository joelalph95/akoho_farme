@extends('layouts.app')
@section('title', 'Comptes')
@section('content')
<h1 class="h3 mb-3">Gestion des comptes</h1>
<div class="row g-3">
    <div class="col-lg-8"><div class="card"><table class="table table-sm mb-0">
        <thead><tr><th>Nom</th><th>E-mail</th><th>Rôle</th><th>Exploitation</th></tr></thead><tbody>
        @foreach($users as $u)
            <tr><td>{{ $u->name }}</td><td>{{ $u->email }}</td><td>{{ $u->roleLabel() }}</td><td>{{ $u->farm?->name ?? '—' }}</td></tr>
        @endforeach</tbody></table></div>
        <div class="mt-3">{{ $users->links() }}</div></div>
    <div class="col-lg-4"><div class="card"><div class="card-header">Nouveau compte</div><div class="card-body">
        <form method="POST" action="{{ route('admin.users.store') }}">@csrf
            <div class="mb-2"><input name="name" value="{{ old('name') }}" class="form-control" placeholder="Nom *" required></div>
            <div class="mb-2"><input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="E-mail *" required></div>
            <div class="mb-2"><input type="password" name="password" class="form-control" placeholder="Mot de passe (8+) *" required></div>
            <div class="mb-2"><select name="role" class="form-select"><option value="manager">Responsable d'exploitation</option><option value="agent">Agent / Technicien</option><option value="admin">Administrateur</option></select></div>
            <div class="mb-2"><select name="farm_id" class="form-select"><option value="">Exploitation…</option>@foreach($farms as $f)<option value="{{ $f->id }}">{{ $f->name }}</option>@endforeach</select></div>
            <button class="btn btn-success w-100">Créer</button>
        </form></div></div></div>
</div>
@endsection
