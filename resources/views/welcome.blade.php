@extends('layouts.main')

@section('content')
<section class="hero">
    <div class="container">
        <h1>Reserve o <span class="highlight">equipamento certo</span> para o seu evento</h1>
        <p class="hero-text">Sistemas de som, microfones, projetores e iluminação, disponíveis para utilização temporária.</p>

        <form class="search" action="/equipamentos" method="GET" role="search">
            <input type="search" name="q" placeholder="Pesquisar equipamentos…" aria-label="Pesquisar equipamentos">
            <button type="submit" class="btn btn-primary">Pesquisar</button>
        </form>
    </div>
</section>


<section class="section">
    <div class="container">
        <h2>Categorias</h2>
        <div class="grid">
            <a href="/equipamentos?tipo=som" class="category category-som">Som</a>
            <a href="/equipamentos?tipo=video" class="category category-video">Vídeo</a>
            <a href="/equipamentos?tipo=luzes" class="category category-luzes">Luzes</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2>Equipamentos disponíveis</h2>
        <div class="grid">
            <article class="card">
                <div class="card-image bg-som"></div>
                <div class="card-body">
                    <h3>Sistema de som</h3>
                    <p class="card-price">[PREÇO] por reserva</p>
                    <a href="/equipamentos/1" class="card-link">Ver detalhes</a>
                </div>
            </article>

            <article class="card">
                <div class="card-image bg-video"></div>
                <div class="card-body">
                    <h3>Microfone</h3>
                    <p class="card-price">[PREÇO] por reserva</p>
                    <a href="/equipamentos/2" class="card-link">Ver detalhes</a>
                </div>
            </article>

            <article class="card">
                <div class="card-image bg-luzes"></div>
                <div class="card-body">
                    <h3>Projetor</h3>
                    <p class="card-price">[PREÇO] por reserva</p>
                    <a href="/equipamentos/3" class="card-link">Ver detalhes</a>
                </div>
            </article>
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
