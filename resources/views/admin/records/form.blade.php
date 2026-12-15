@extends('layouts.main')

@section('content')
    <section class="page">
        <div class="container">
            <p class="back-link-top">
                <a href="{{ route('admin.records.index') }}" class="back-link">← Voltar aos registos</a>
            </p>

            <h1 class="page-title">{{ $record->exists ? 'Editar registo #'.$record->id : 'Novo registo' }}</h1>

            <form method="POST" class="panel form-panel"
                  action="{{ $record->exists ? route('admin.records.update', $record) : route('admin.records.store') }}">
                @csrf
                @if ($record->exists)
                    @method('PUT')
                @endif

                @if ($record->exists)
                    <p>
                        <strong>Reserva #{{ $record->reservation_id }}</strong>
                        · {{ $record->reservation->user->name ?? '—' }}
                    </p>
                @else
                    <div class="form-group">
                        <label for="reservation_id">Reserva (sem registo)</label>
                        <select id="reservation_id" name="reservation_id" required>
                            <option value="">Escolher…</option>
                            @foreach ($reservations as $reservation)
                                <option value="{{ $reservation->id }}" @selected((string) old('reservation_id') === (string) $reservation->id)>
                                    #{{ $reservation->id }} · {{ $reservation->user->name ?? '—' }}
                                </option>
                            @endforeach
                        </select>
                        @if ($reservations->isEmpty())
                            <p class="form-error">Todas as reservas já têm registo.</p>
                        @endif
                        @error('reservation_id') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                @endif

                <div class="form-group">
                    <label for="type">Estado</label>
                    <select id="type" name="type" required>
                        @foreach ($tipos as $tipo)
                            <option value="{{ $tipo }}" @selected(old('type', $record->type ?? 'Reserved') === $tipo)>
                                {{ ['Reserved' => 'Reservada', 'In use' => 'Em uso', 'Returned' => 'Devolvida'][$tipo] }}
                            </option>
                        @endforeach
                    </select>
                    @error('type') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="btn btn-primary">Guardar</button>
            </form>
        </div>
    </section>
@endsection
