@extends('layouts.main')

@section('content')
    <canvas id="pie" height="120"></canvas>
    <canvas id="bar" height="120"></canvas>
    <canvas id="line" height="120"></canvas>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
        new Chart(document.getElementById('pie'), {
            type: 'pie',
            data: {
                labels: @json(array_keys($pie)),
                datasets: [{ data: @json(array_values($pie)) }]
            }
        });

        new Chart(document.getElementById('bar'), {
            type: 'bar',
            data: {
                labels: @json($porCategoria->keys()),
                datasets: [{ label: 'Reservas', data: @json($porCategoria->values()) }]
            }
        });

        // Top 3 por categoria: um dataset por categoria, eixo X = posição
        const top = @json($top);
        new Chart(document.getElementById('line'), {
            type: 'line',
            data: {
                labels: ['1.º', '2.º', '3.º'],
                datasets: Object.entries(top).map(([tipo, itens]) => ({
                    label: tipo,
                    data: itens.map(i => i.total),
                    names: itens.map(i => i.name)
                }))
            },
            options: {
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
