@extends('layouts.main')

@section('content')
    <section class="page">
        <div class="container">
            <h1 class="page-title">Gestão</h1>
            @include('admin._nav')

            <div class="toolbar">
                <p class="list-count">{{ $users->total() }} utilizadores</p>
                <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-small">Novo utilizador</a>
            </div>

            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Email</th>
                            <th>Idade</th>
                            <th>Perfil</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->age ?? '—' }}</td>
                                <td>{{ $user->type === 'Admin' ? 'Administrador' : 'Cliente' }}</td>
                                <td class="actions">
                                    @if ($user->is(auth()->user()))
                                        <span>A sua conta</span>
                                    @else
                                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-small btn-outline">Editar</a>
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                              onsubmit="return confirm('Apagar este utilizador?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-small btn-danger">Apagar</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="empty-state">Ainda não há utilizadores.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $users->links() }}
        </div>
    </section>
@endsection
