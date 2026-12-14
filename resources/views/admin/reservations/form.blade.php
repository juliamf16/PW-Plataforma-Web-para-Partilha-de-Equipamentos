@extends('layouts.main')

@section('content')
    @php
        $selected = old('equipment_ids', $reservation->exists ? $reservation->equipments->pluck('id')->all() : []);
    @endphp

    <section class="page">
        <div class="container">
            <p class="back-link-top">
                <a href="{{ route('admin.reservations.index') }}" class="back-link">← Voltar às reservas</a>
            </p>

            <h1 class="page-title">{{ $reservation->exists ? 'Editar reserva #'.$reservation->id : 'Nova reserva' }}</h1>

            <form method="POST" class="panel form-panel"
                  action="{{ $reservation->exists ? route('admin.reservations.update', $reservation) : route('admin.reservations.store') }}">
                @csrf
                @if ($reservation->exists)
                    @method('PUT')
                @endif

                <div class="form-group">
                    <label for="user_id">Cliente</label>
                    <select id="user_id" name="user_id" required>
                        <option value="">Escolher…</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" @selected((string) old('user_id', $reservation->user_id) === (string) $user->id)>
                                {{ $user->name }} ({{ $user->email }})
                            </option>
                        @endforeach
                    </select>
                    @error('user_id') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div class="form-group">
                    <label>Equipamentos</label>
                    <div class="checks">
                        @foreach ($equipments as $equipment)
                            <label class="check">
                                <input type="checkbox" name="equipment_ids[]" value="{{ $equipment->id }}"
                                       @checked(in_array($equipment->id, $selected))>
                                {{ $equipment->name }} <small>({{ $equipment->type }})</small>
                            </label>
                        @endforeach
                    </div>
                    @error('equipment_ids') <p class="form-error">{{ $message }}</p> @enderror
                    @error('equipment_ids.*') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="start_date">Início</label>
                        <input type="date" id="start_date" name="start_date"
                               value="{{ old('start_date', $reservation->start_date?->format('Y-m-d')) }}" required>
                        @error('start_date') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="form-group">
                        <label for="end_date">Fim</label>
                        <input type="date" id="end_date" name="end_date"
                               value="{{ old('end_date', $reservation->end_date?->format('Y-m-d')) }}" required>
                        @error('end_date') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                @if ($reservation->exists)
                    <div class="form-group">
                        <label for="return_date">Data de devolução (vazio = por devolver)</label>
                        <input type="date" id="return_date" name="return_date"
                               value="{{ old('return_date', $reservation->return_date?->format('Y-m-d')) }}">
                        @error('return_date') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                @endif

                <button type="submit" class="btn btn-primary">Guardar</button>
            </form>
        </div>
    </section>
@endsection
