@extends('layouts.main')

@section('content')
    @php
        $estados = [
            'Reserved' => ['Reservada', 'badge-reserved'],
            'In use' => ['Em uso', 'badge-inuse'],
            'Returned' => ['Devolvida', 'badge-returned'],
        ];
        [$label, $classe] = $estados[$record->type];
        $reservation = $record->reservation;
    @endphp

    <section class="page">
        <div class="container">
            <p class="back-link-top">
                <a href="{{ route('records.index') }}" class="back-link">← Voltar aos registos</a>
            </p>

            <div class="panel">
                <span class="badge {{ $classe }}">{{ $label }}</span>
                <h1 class="page-title">Registo #{{ $record->id }}</h1>

                <p><strong>Reserva:</strong> #{{ $reservation->id }}</p>
                <p><strong>Feita em:</strong> {{ $reservation->reservation_date->format('d/m/Y') }}</p>
                <p><strong>Período:</strong>
                    {{ $reservation->start_date->format('d/m/Y') }} a {{ $reservation->end_date->format('d/m/Y') }}
                </p>
                <p><strong>Devolução:</strong>
                    {{ $reservation->return_date ? $reservation->return_date->format('d/m/Y') : 'Por devolver' }}
                </p>

                <h2>Equipamentos</h2>
                <ul>
                    @foreach ($reservation->equipments as $equipment)
                        <li>
                            <a href="{{ route('equipments.show', $equipment) }}">{{ $equipment->name }}</a>
                            · {{ number_format($equipment->reservation_price, 2, ',', ' ') }} € por dia
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>
@endsection
