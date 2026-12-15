@extends('layouts.main')

@section('content')
    @php
        $estados = [
            'Reserved' => ['Reservada', 'badge-reserved'],
            'In use' => ['Em uso', 'badge-inuse'],
            'Returned' => ['Devolvida', 'badge-returned'],
        ];
    @endphp

    <section class="page">
        <div class="container">
            <h1 class="page-title">Os meus registos</h1>

            <div class="grid">
                @forelse ($records as $record)
                    @php [$label, $classe] = $estados[$record->type]; @endphp

                    <article class="panel">
                        <span class="badge {{ $classe }}">{{ $label }}</span>
                        <h2>Registo #{{ $record->id }}</h2>
                        <p>Reserva #{{ $record->reservation_id }}</p>
                        <p>{{ $record->reservation->equipments->pluck('name')->implode(', ') }}</p>
                        <a href="{{ route('records.show', $record) }}" class="card-link">Ver detalhes</a>
                    </article>
                @empty
                    <p class="empty-state">Ainda não tens registos.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
