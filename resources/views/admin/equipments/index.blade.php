@extends('layouts.main')

@section('content')
    <section class="page">
        <div class="container">
            <h1 class="page-title">Gestão</h1>
            @include('admin._nav')

            <div class="toolbar">
                <p class="list-count">{{ $equipments->total() }} equipamentos</p>
                <a href="{{ route('admin.equipments.create') }}" class="btn btn-primary btn-small">Novo equipamento</a>
            </div>

            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Categoria</th>
                            <th>Preço por dia</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($equipments as $equipment)
                            <tr>
                                <td>{{ $equipment->name }}</td>
                                <td>{{ $equipment->type }}</td>
                                <td>{{ number_format($equipment->reservation_price, 2, ',', ' ') }} €</td>
                                <td class="actions">
                                    <a href="{{ route('admin.equipments.edit', $equipment) }}" class="btn btn-small btn-outline">Editar</a>
                                    <form method="POST" action="{{ route('admin.equipments.destroy', $equipment) }}"
                                          onsubmit="return confirm('Apagar este equipamento?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-small btn-danger">Apagar</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="empty-state">Ainda não há equipamentos.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $equipments->links() }}
        </div>
    </section>
@endsection
