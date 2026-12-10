@if($vaccination->status !== 'done')
    @can('perform', $vaccination)
        <button type="button" class="btn btn-sm btn-outline-success" data-bs-toggle="collapse" data-bs-target="#perform-{{ $vaccination->id }}">Enregistrer</button>
        <div class="collapse mt-2" id="perform-{{ $vaccination->id }}">
            <form method="POST" action="{{ route('vaccinations.perform', $vaccination) }}" class="row g-2 text-start">
                @csrf
                <div class="col-12"><input type="date" name="done_at" value="{{ today()->toDateString() }}" class="form-control form-control-sm" required></div>
                <div class="col-7">
                    <select name="input_id" class="form-select form-select-sm">
                        <option value="">Vaccin utilisé (stock)…</option>
                        @foreach($vaccines as $vac)
                            <option value="{{ $vac->id }}" @selected($vaccination->input_id === $vac->id)>{{ $vac->name }} ({{ $vac->quantity_available }} {{ $vac->unit }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-5"><input type="number" step="0.01" name="quantity_used" class="form-control form-control-sm" placeholder="Doses" value="{{ $vaccination->flock->current_count }}"></div>
                <div class="col-12"><input name="notes" class="form-control form-control-sm" placeholder="Observation (facultatif)"></div>
                <div class="col-12"><button class="btn btn-sm btn-success">Valider</button></div>
            </form>
        </div>
    @endcan
@else
    <small class="text-muted">Le {{ $vaccination->done_at->format('d/m/Y') }}{{ $vaccination->performer ? ' par ' . $vaccination->performer->name : '' }}</small>
@endif
