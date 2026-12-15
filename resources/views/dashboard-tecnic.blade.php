@extends('layouts.main')

@section('content')
    <section class="page">
        <div class="container">
            <h1 class="page-title">Dashboard técnico</h1>

            {{-- Um só formulário com os dois filtros, para um não apagar o outro --}}
            <form method="GET" action="{{ route('dashboard-tecnic') }}" class="filters">
                <select name="categoria" aria-label="Categoria">
                    <option value="">Todas as categorias</option>
                    @foreach ($tipos as $tipo)
                        <option value="{{ $tipo }}" @selected($categoria === $tipo)>{{ $tipo }}</option>
                    @endforeach
                </select>

                <select name="user_id" aria-label="Utilizador">
                    <option value="">Todos os utilizadores</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" @selected((string) $userId === (string) $user->id)>
                            #{{ $user->id }} {{ $user->name }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="btn btn-primary">Filtrar</button>
            </form>

            <h2>Reservas por mês</h2>
            <canvas id="bar" height="120"></canvas>

            <h2>Reservas por utilizador</h2>
            <canvas id="line" height="120"></canvas>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
        new Chart(document.getElementById('bar'), {
            type: 'bar',
            data: {
                labels: @json($porMes->keys()),
                datasets: [{ label: 'Reservas', data: @json($porMes->values()) }]
            },
            options: { scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
        });

        new Chart(document.getElementById('line'), {
            type: 'line',
            data: {
                labels: @json($meses),
                datasets: @json($series)
            },
            options: { scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
        });
    </script>
@endsection
