@extends('layouts.main')

@section('content')
    <section class="page">
        <div class="container">
            <p class="back-link-top">
                <a href="{{ route('admin.equipments.index') }}" class="back-link">← Voltar aos equipamentos</a>
            </p>

            <h1 class="page-title">{{ $equipment->exists ? 'Editar equipamento' : 'Novo equipamento' }}</h1>

            <form method="POST" class="panel form-panel"
                  action="{{ $equipment->exists ? route('admin.equipments.update', $equipment) : route('admin.equipments.store') }}">
                @csrf
                @if ($equipment->exists)
                    @method('PUT')
                @endif

                <div class="form-group">
                    <label for="name">Nome</label>
                    <input type="text" id="name" name="name" maxlength="45" value="{{ old('name', $equipment->name) }}" required>
                    @error('name') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div class="form-group">
                    <label for="description">Descrição</label>
                    <textarea id="description" name="description" maxlength="200" required>{{ old('description', $equipment->description) }}</textarea>
                    @error('description') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="type">Categoria</label>
                        <select id="type" name="type" required>
                            @foreach ($tipos as $tipo)
                                <option value="{{ $tipo }}" @selected(old('type', $equipment->type ?? 'Other') === $tipo)>{{ $tipo }}</option>
                            @endforeach
                        </select>
                        @error('type') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="form-group">
                        <label for="reservation_price">Preço por dia (€)</label>
                        <input type="number" step="0.01" min="0" id="reservation_price" name="reservation_price"
                               value="{{ old('reservation_price', $equipment->reservation_price) }}" required>
                        @error('reservation_price') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Guardar</button>
            </form>
        </div>
    </section>
@endsection
