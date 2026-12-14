<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Partilha de Equipamentos</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>

<header class="site-header">
    <div class="container header-inner">
        <a href="/" class="brand"><img src="/img/lendly-logo4-com-nome.png" alt="Lendly"></a>
        <nav class="main-nav" aria-label="Navegação principal">
            <a href="/equipments">Equipamentos</a>
            <a href="/how-it-works">Como funciona</a>
            @guest
                <a href="/dashboard-general">Dashboard</a>
            @endguest
            @auth
                <a href="/reservation">Reservas</a>
                <a href="/dashboard-personal">Dashboard</a>
            @endauth
            @auth
                <a href="/dashboard-tecnic">Dashboard</a>
            @endauth
            <a href="/contacts">Contatos</a>
            @guest
                <a href="/login">Entrar</a>
                <a href="/register" class="btn btn-primary btn-small">Registar</a>
            @endguest
            @auth
                <form action="{{ route('logout') }}" method="POST" class="logout-form">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-small">Sair</button>
                </form>
            @endauth
        </nav>
    </div>
</header>


<main>
    @if(session('msg'))
        <div class="msg-sucesso">
            <p class = "msg">{{session('msg')}}</p>
        </div>
    @endif
    @yield('content')
</main>

<footer class="site-footer">
    <div class="container grid footer-grid">
        <div>
            <p class="footer-brand">Lendy</p>
            <p class="footer-text">Reserva de equipamentos eletrónicos para utilização temporária.</p>
        </div>
        <div>
            <h4 class="footer-title footer-title-yellow">Navegação</h4>
            <ul>
                <li><a href="/equipamentos">Equipamentos</a></li>
                <li><a href="/login">Entrar</a></li>
                <li><a href="/register">Registar</a></li>
            </ul>
        </div>
        <div>
            <h4 class="footer-title footer-title-pink">Contactos</h4>
            <ul>
                <li><a href="mailto:info@lendly.pt">info@lendly.pt</a></li>
                <li>+351 296 000 000</li>
                <li>Rua Mãe de Deus, 10, Ponta Delgada</li>
            </ul>
        </div>
    </div>
    <div class="container footer-bottom">
        <p class="footer-copy">&copy; {{ date('Y') }} Lendly. Todos os direitos reservados.</p>
        <p class="footer-course">Programação Web 2026/2027 · Grupo 5</p>
    </div>
</footer>

</body>
</html>
