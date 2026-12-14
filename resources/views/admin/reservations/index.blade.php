@extends('layouts.main')

@section('content')
    <section class="page">
        <div class="container">
            <h1 class="page-title">Gestão</h1>
            @include('admin._nav')

            <div class="toolbar">
                <p class="list-count">{{ $reservations->total() }} reservas</p>
                <a href="{{ route('admin.reservations.create') }}" class="btn btn-primary btn-small">Nova reserva</a>
            </div>

            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Cliente</th>
                            <th>Equipamentos</th>
                            <th>Período</th>
                            <th>Devolução</th>
                            <th>Estado</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($reservations as $reservation)
                            <tr>
                                <td>{{ $reservation->id }}</td>
                                <td>{{ $reservation->user->name ?? '—' }}</td>
                                <td>{{ $reservation->equipments->pluck('name')->implode(', ') }}</td>
                                <td>
                                    {{ $reservation->start_date->format('d/m/Y') }}
                                    – {{ $reservation->end_date->format('d/m/Y') }}
                                </td>
                                <td>{{ $reservation->return_date ? $reservation->return_date->format('d/m/Y') : '—' }}</td>
                                <td>
                                    @if ($reservation->record)
                                        <span class="badge {{ $reservation->record->state_class }}">{{ $reservation->record->state_label }}</span>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="actions">
                                    @unless ($reservation->return_date)
                                        <form method="POST" action="{{ route('admin.reservations.return', $reservation) }}"
                                              onsubmit="return confirm('Registar a devolução hoje?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-small btn-light">Devolvida</button>
                                        </form>
                                    @endunless
                                    <a href="{{ route('admin.reservations.edit', $reservation) }}" class="btn btn-small btn-outline">Editar</a>
                                    <form method="POST" action="{{ route('admin.reservations.destroy', $reservation) }}"
                                          onsubmit="return confirm('Apagar esta reserva?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-small btn-danger">Apagar</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="empty-state">Ainda não há reservas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $reservations->links() }}
        </div>
    </section>
@endsection
