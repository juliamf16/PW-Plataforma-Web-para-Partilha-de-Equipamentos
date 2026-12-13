@extends('layouts.main')

@section('content')
    <div class="eventos-page detalhe-evento">
        <h1 class="page-title">{{ $event->title }}</h1>

        <img src="/img/uac.jpg" alt="Imagem do evento {{ $event->title }}" class="detalhe-imagem">

        <p class="card-data">
            📅 {{ \Carbon\Carbon::parse($event->event_date)->format('d/m/Y H:i') }}
        </p>
        <p class="card-info"><strong></strong>Gestor Evento</p>
        <p class="card-info"><strong></strong>{{ $eventOwner ['name'] }}</p>
        <p class="card-info"><strong>Descrição:</strong> {{ $event->description }}</p>
        <p class="card-info"><strong>Local:</strong> {{ $event->location }}</p>
        <p class="card-info"><strong>Categoria:</strong> {{ ucfirst($event->category) }}</p>
        <p class="card-info"><strong>Número de participantes:</strong> {{ $event->capacity }}</p>
        @auth()
            <form action="/{{ route('evento.join', $event->id) }}" method="POST">
                @csrf
                <button type="submit" class="btn-participar">Participar</button>
            </form>
            <br>
            <br>
        @endauth()
        <a class="btn-evento" href="/">← Voltar aos eventos</a>
    </div>
@endsection
