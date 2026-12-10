@extends('layouts.app')
@section('title', 'Notifications')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Notifications</h1>
    <form method="POST" action="{{ route('notifications.read') }}">@csrf<button class="btn btn-outline-secondary btn-sm">Tout marquer comme lu</button></form>
</div>
<div class="list-group">
@forelse($notifications as $n)
    <div class="list-group-item {{ $n->read_at ? '' : 'list-group-item-' . ($n->data['level'] ?? 'info') }}">
        {{ $n->data['message'] ?? '' }} <small class="text-muted ms-2">{{ $n->created_at->diffForHumans() }}</small>
    </div>
@empty
    <div class="list-group-item text-muted">Aucune notification. (Les alertes sont envoyées via la file d'attente : lancez <code>php artisan queue:work</code>.)</div>
@endforelse
</div>
<div class="mt-3">{{ $notifications->links() }}</div>
@endsection
