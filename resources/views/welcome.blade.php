@extends('layouts.main')

@section('content')
    <section class="hero">
        <div class="container">
            <h1>Reserve o <span class="highlight">equipamento certo</span> para o seu evento</h1>
            <p class="hero-text">Sistemas de som, microfones, projetores e iluminação, disponíveis para utilização temporária.</p>

            <form class="search" action="{{ route('equipments.index') }}" method="GET" role="search">
                <input type="search" name="q" placeholder="Pesquisar equipamentos…" aria-label="Pesquisar equipamentos">
                <button type="submit" class="btn btn-primary">Pesquisar</button>
            </form>
        </div>
    </section>


    <section class="section">
        <div class="container">
            <h2>Categorias</h2>
            <div class="grid">
                <a href="{{ route('equipments.index', ['tipo' => 'Sound System']) }}" class="category category-som">Som</a>
                <a href="{{ route('equipments.index', ['tipo' => 'Video System']) }}" class="category category-video">Vídeo</a>
                <a href="{{ route('equipments.index', ['tipo' => 'Light System']) }}" class="category category-luzes">Luzes</a>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <h2>Equipamentos disponíveis</h2>
            <div class="grid">
                @forelse ($equipments as $equipment)
                    <article class="card">
                        <div class="card-image {{ $equipment->visual_class }}"></div>
                        <div class="card-body">
                            <h3>{{ $equipment->name }}</h3>
                            <p class="card-price">
                                {{ number_format($equipment->reservation_price, 2, ',', ' ') }} € por dia
                            </p>
                            <a href="{{ route('equipments.show', $equipment) }}" class="card-link">Ver detalhes</a>
                        </div>
                    </article>
                @empty
                    <p class="empty-state">Ainda não há equipamentos.</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Como funciona -->
    <section class="steps" id="como-funciona">
        <div class="container grid">
            <div>
                <h3 class="step-title step-1">1. Registe-se</h3>
                <p>Crie a sua conta e inicie sessão.</p>
            </div>
            <div>
                <h3 class="step-title step-2">2. Reserve</h3>
                <p>Escolha um ou mais equipamentos e as datas.</p>
            </div>
            <div>
                <h3 class="step-title step-3">3. Consulte o histórico</h3>
                <p>Veja as suas reservas e devoluções no seu painel.</p>
            </div>
        </div>
    </section>
@endsection
