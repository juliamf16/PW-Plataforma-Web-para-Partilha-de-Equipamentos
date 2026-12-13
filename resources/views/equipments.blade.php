@extends('layouts.main')

@section('content')
    <section class="page">
        <div class="container">
            <h1 class="page-title">Equipamentos</h1>

            {{-- Pesquisa --}}
            <form class="search search-wide" action="{{ route('equipments.index') }}" method="GET" role="search">
                @if (request('tipo'))
                    <input type="hidden" name="tipo" value="{{ request('tipo') }}">
                @endif
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Pesquisar equipamentos…" aria-label="Pesquisar equipamentos">
                <button type="submit" class="btn btn-primary">Pesquisar</button>
            </form>

            {{-- Filtro por categoria --}}
            <nav class="filters" aria-label="Filtrar por categoria">
                <a href="{{ route('equipments.index', ['q' => request('q')]) }}"
                   class="chip {{ request('tipo') ? '' : 'chip-active' }}">Todos</a>

                @foreach (['Sound System' => 'Som', 'Video System' => 'Vídeo', 'Light System' => 'Luzes', 'Other' => 'Outros'] as $value => $label)
                    <a href="{{ route('equipments.index', ['q' => request('q'), 'tipo' => $value]) }}"
                       class="chip {{ request('tipo') === $value ? 'chip-active' : '' }}">{{ $label }}</a>
                @endforeach
            </nav>

            <p class="list-count">
                {{ $equipments->total() }} {{ $equipments->total() === 1 ? 'equipamento encontrado' : 'equipamentos encontrados' }}
            </p>

            {{-- Lista --}}
            <div class="grid">
                @forelse ($equipments as $equipment)
                    <article class="card">
                        <div class="card-image {{ $equipment->visual_class }}"></div>
                        <div class="card-body">
                            <h3>{{ $equipment->name }}</h3>
                            <p class="card-price">
                                {{ number_format($equipment->reservartion_price, 2, ',', ' ') }} € por dia
                            </p>
                            <p class="card-desc">{{ Str::limit($equipment->description, 70) }}</p>
                            <a href="{{ route('equipments.show', $equipment) }}" class="card-link">Ver detalhes</a>
                        </div>
                    </article>
                @empty
                    <p class="empty-state">Não foram encontrados equipamentos.</p>
                @endforelse
            </div>

            {{ $equipments->links() }}
        </div>
    </section>
@endsection
