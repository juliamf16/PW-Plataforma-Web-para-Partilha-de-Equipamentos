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
            <h1 class="page-title">As minhas reservas</h1>

            <div class="grid">
                @forelse ($reservations as $reservation)
                    @php
                        [$label, $classe] = $estados[$reservation->record->type ?? 'Reserved'];
                        $dias = (int) $reservation->start_date->diffInDays($reservation->end_date) + 1;
                        $total = $reservation->equipments->sum('reservation_price') * $dias;
                    @endphp

                    <article class="panel">
                        <span class="badge {{ $classe }}">{{ $label }}</span>
                        <h2>Reserva #{{ $reservation->id }}</h2>

                        <p>
                            {{ $reservation->start_date->format('d/m/Y') }}
                            a {{ $reservation->end_date->format('d/m/Y') }}
                            ({{ $dias }} {{ $dias === 1 ? 'dia' : 'dias' }})
                        </p>

                        <p>{{ $reservation->equipments->pluck('name')->implode(', ') }}</p>

                        @if ($reservation->return_date)
                            <p>Devolvida em {{ $reservation->return_date->format('d/m/Y') }}</p>
                        @endif

                        <p><strong>{{ number_format($total, 2, ',', ' ') }} €</strong></p>

                        @if ($reservation->record)
                            <a href="{{ route('records.show', $reservation->record) }}" class="card-link">Ver registo</a>
                        @endif
                    </article>
                @empty
                    <p class="empty-state">
                        Ainda não tens reservas.
                        <a href="{{ route('equipments.index') }}">Ver equipamentos</a>
                    </p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
