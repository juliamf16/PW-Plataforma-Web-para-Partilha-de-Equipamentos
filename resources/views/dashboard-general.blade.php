@extends('layouts.main')

@section('content')
    <section class="page">
        <div class="container">
            <h1 class="page-title">Dashboard Geral</h1>

            <div class="charts">
                <div class="chart-card">
                    <h2>Equipamentos reservados e disponíveis</h2>
                    <div style="height: 300px;">
                        <canvas id="pie"></canvas>
                    </div>
                </div>

                <div class="chart-card">
                    <h2>Reservas por categoria</h2>
                    <div style="height: 300px;">
                        <canvas id="bar"></canvas>
                    </div>
                </div>

                <div class="chart-card chart-card-wide">
                    <h2>Top 3 equipamentos por categoria</h2>
                    <div style="height: 300px;">
                        <canvas id="line"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </section>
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

        new Chart(document.getElementById('bar'), {
            type: 'bar',
            data: {
                labels: @json($porCategoria->keys()),
                datasets: [{ label: 'Reservas', data: @json($porCategoria->values()) }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
            }
        });

        // Top 3 por categoria: um dataset por categoria, eixo X = posição
        const topPorTipo = @json($top);
        new Chart(document.getElementById('line'), {
            type: 'line',
            data: {
                labels: ['1.º', '2.º', '3.º'],
                datasets: Object.entries(topPorTipo).map(([tipo, itens]) => ({
                    label: tipo,
                    data: itens.map(i => i.total),
                    names: itens.map(i => i.name)
                }))
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: c => `${c.dataset.label}: ${c.dataset.names[c.dataIndex]} (${c.parsed.y})`
                        }
                    }
                }
            }
        });
    </script>
@endsection
