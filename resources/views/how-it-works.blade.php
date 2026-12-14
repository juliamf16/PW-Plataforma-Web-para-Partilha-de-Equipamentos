@extends('layouts.main')

@section('content')
    <section class="page">
        <div class="container">
            <h1 class="page-title">Como reservar um equipamento</h1>
            <p class="page-intro">
                Reservar é simples: escolhe o que precisas, indica as datas e acompanha tudo no teu painel.
            </p>

            <ol class="how-steps">
                <li class="how-step">
                    <span class="how-number">1</span>
                    <div class="panel">
                        <h2>Crie a sua conta</h2>
                        <p>Registe-se com o seu nome, email e palavra-passe e inicie sessão. Só os clientes com sessão iniciada podem fazer reservas, mas qualquer pessoa pode consultar os equipamentos.</p>
                    </div>
                </li>

                <li class="how-step">
                    <span class="how-number">2</span>
                    <div class="panel">
                        <h2>Escolha os equipamentos</h2>
                        <p>Procure na barra de pesquisa ou navegue pelas categorias (Som, Vídeo e Luzes). Pode escolher um ou vários equipamentos na mesma reserva.</p>
                    </div>
                </li>

                <li class="how-step">
                    <span class="how-number">3</span>
                    <div class="panel">
                        <h2>Indique as datas</h2>
                        <p>Defina o dia de início e o dia de fim da utilização. O sistema só aceita datas válidas e equipamentos que estejam livres nesse período.</p>
                    </div>
                </li>

                <li class="how-step">
                    <span class="how-number">4</span>
                    <div class="panel">
                        <h2>Confirme a reserva</h2>
                        <p>O preço total é calculado automaticamente: o valor de cada equipamento a multiplicar pelo número de dias, somado. Depois de confirmar, a reserva fica registada no seu histórico.</p>
                    </div>
                </li>

                <li class="how-step">
                    <span class="how-number">5</span>
                    <div class="panel">
                        <h2>Use e devolva</h2>
                        <p>Utilize o equipamento durante o período reservado e devolva-o no fim. A devolução é registada pela equipa e a reserva fica concluída.</p>
                    </div>
                </li>
            </ol>

            <h2 class="how-subtitle">Estados de uma reserva</h2>
            <p class="how-subtext">Pode acompanhar cada reserva no seu painel e no histórico.</p>

            <div class="grid">
                <div class="panel">
                    <span class="badge badge-reserved">Reservado</span>
                    <p>A reserva está confirmada, mas o período de utilização ainda não começou.</p>
                </div>
                <div class="panel">
                    <span class="badge badge-inuse">Em utilização</span>
                    <p>O equipamento está consigo, dentro das datas reservadas.</p>
                </div>
                <div class="panel">
                    <span class="badge badge-returned">Devolvido</span>
                    <p>O equipamento foi devolvido e a reserva está concluída.</p>
                </div>
            </div>

            <div class="cta-band">
                <div>
                    <h2>Pronto para reservar?</h2>
                    <p>Veja o que está disponível ou crie a sua conta.</p>
                </div>
                <div class="cta-actions">
                    <a href="{{ route('equipments.index') }}" class="btn btn-light">Ver equipamentos</a>
                    <a href="/register" class="btn btn-outline-light">Criar conta</a>
                </div>
            </div>
        </div>
    </section>
@endsection
