@extends('layouts.main')

@section('content')
    <section class="page">
        <div class="container">
            <p class="back-link-top">
                <a href="{{ route('admin.users.index') }}" class="back-link">← Voltar aos utilizadores</a>
            </p>

            <h1 class="page-title">{{ $user->exists ? 'Editar utilizador' : 'Novo utilizador' }}</h1>

            <form method="POST" class="panel form-panel"
                  action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}">
                @csrf
                @if ($user->exists)
                    @method('PUT')
                @endif

                <div class="form-group">
                    <label for="name">Nome</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                    @error('name') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                    @error('email') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div class="form-group">
                    <label for="password">Palavra-passe {{ $user->exists ? '(deixe vazio para manter)' : '' }}</label>
                    <input type="password" id="password" name="password" minlength="8"
                           autocomplete="new-password" {{ $user->exists ? '' : 'required' }}>
                    @error('password') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="age">Idade</label>
                        <input type="number" id="age" name="age" min="1" max="120" value="{{ old('age', $user->age) }}">
                        @error('age') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="form-group">
                        <label for="type">Perfil</label>
                        <select id="type" name="type" required>
                            @foreach ($tipos as $tipo)
                                <option value="{{ $tipo }}" @selected(old('type', $user->type ?? 'Client') === $tipo)>
                                    {{ $tipo === 'Admin' ? 'Administrador' : 'Cliente' }}
                                </option>
                            @endforeach
                        </select>
                        @error('type') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Guardar</button>
            </form>
        </div>
    </section>
@endsection
