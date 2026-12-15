@extends('layouts.main')

@section('content')
    <section class="page">
        <div class="container">
            <h1 class="page-title">Gestão</h1>
            @include('admin._nav')

            <div class="toolbar">
                <p class="list-count">{{ $records->total() }} registos</p>
                <a href="{{ route('admin.records.create') }}" class="btn btn-primary btn-small">Novo registo</a>
            </div>

            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Reserva</th>
                            <th>Cliente</th>
                            <th>Equipamentos</th>
                            <th>Estado</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($records as $record)
                            <tr>
                                <td>{{ $record->id }}</td>
                                <td>#{{ $record->reservation_id }}</td>
                                <td>{{ $record->reservation->user->name ?? '—' }}</td>
                                <td>{{ $record->reservation->equipments->pluck('name')->implode(', ') }}</td>
                                <td><span class="badge {{ $record->state_class }}">{{ $record->state_label }}</span></td>
                                <td class="actions">
                                    <a href="{{ route('admin.records.edit', $record) }}" class="btn btn-small btn-outline">Editar</a>
                                    <form method="POST" action="{{ route('admin.records.destroy', $record) }}"
                                          onsubmit="return confirm('Apagar este registo?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-small btn-danger">Apagar</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="empty-state">Ainda não há registos.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $records->links() }}
        </div>
    </section>
@endsection
