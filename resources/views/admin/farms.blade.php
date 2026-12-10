@extends('layouts.app')
@section('title', 'Exploitations')
@section('content')
<h1 class="h3 mb-3">Exploitations</h1>
<div class="row g-3">
    <div class="col-lg-8"><div class="card"><table class="table table-sm mb-0">
        <thead><tr><th>Nom</th><th>Localisation</th><th>Capacité</th><th>Utilisateurs</th><th>Bandes</th><th>Statut</th></tr></thead><tbody>
        @foreach($farms as $f)
            <tr><td>{{ $f->name }}</td><td>{{ $f->location }}</td><td>{{ $f->capacity }}</td><td>{{ $f->users_count }}</td><td>{{ $f->flocks_count }}</td><td>{{ $f->status }}</td></tr>
        @endforeach</tbody></table></div></div>
    <div class="col-lg-4"><div class="card"><div class="card-header">Nouvelle exploitation</div><div class="card-body">
        <form method="POST" action="{{ route('admin.farms.store') }}">@csrf
            <div class="mb-2"><input name="name" class="form-control" placeholder="Nom *" required></div>
            <div class="mb-2"><input name="location" class="form-control" placeholder="Localisation *" required></div>
            <div class="mb-2"><input type="number" min="1" name="capacity" class="form-control" placeholder="Capacité (sujets) *" required></div>
            <div class="mb-2"><select name="status" class="form-select"><option value="active">Active</option><option value="inactive">Inactive</option></select></div>
            <button class="btn btn-success w-100">Créer</button>
        </form></div></div></div>
</div>
@endsection
