@extends('layouts.main')

@section('content')
    <section class="page">

    <div class="container">
        <h1 class="page-title">Dashboard Pessoal</h1>
        <h2 class="page-subtitle">Gráfico de estado dos equipamentos:</h2>
    </div>
    <div style="max-width: 350px; height: 350px; margin: 0 auto;">
        <canvas id="pie" height="120"></canvas>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
        new Chart(document.getElementById('pie'), {
            type: 'pie',
            data: {
                labels: @json(array_keys($pie)),
                datasets: [{ data: @json(array_values($pie)) }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    </script>
    </section>

@endsection
