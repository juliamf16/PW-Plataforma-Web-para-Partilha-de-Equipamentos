@extends('layouts.main')

@section('content')

    <canvas id="pie" height="120"></canvas>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
        new Chart(document.getElementById('pie'), {
            type: 'pie',
            data: {
                labels: @json(array_keys($pie)),
                datasets: [{ data: @json(array_values($pie)) }]
            }
        });
    </script>

@endsection
