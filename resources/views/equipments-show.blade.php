@extends('layouts.main')

@section('content')
    <section class="page">
        <div class="container">
            <p class="back-link-top">
                <a href="{{ route('equipments.index') }}" class="back-link">← Voltar aos equipamentos</a>
            </p>

            <div class="detail-layout">
                <div class="detail-visual {{ $equipment->visual_class }}"></div>

                <div class="detail-info">
                    <span class="badge badge-tipo">{{ $equipment->type }}</span>
                    <h1 class="page-title">{{ $equipment->name }}</h1>

                    <p class="detail-price">
                        {{ number_format($equipment->reservation_price, 2, ',', ' ') }} € <span>por dia</span>
                    </p>

                    <p class="detail-description">{{ $equipment->description }}</p>

                    <div class="panel reserve-box">
                        <h2>Reservar este equipamento</h2>

                        @auth
                            <form method="POST" action="{{ route('reservations.store') }}">
                                @csrf
                                <input type="hidden" name="equipment_ids[]" value="{{ $equipment->id }}">

                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="start_date">Início</label>
                                        <input type="date" id="start_date" name="start_date"
                                               min="{{ now()->toDateString() }}"
                                               value="{{ old('start_date') }}" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="end_date">Fim</label>
                                        <input type="date" id="end_date" name="end_date"
                                               min="{{ now()->toDateString() }}"
                                               value="{{ old('end_date') }}" required>
                                    </div>
                                </div>

                                @foreach ($errors->all() as $error)
                                    <p class="form-error">{{ $error }}</p>
                                @endforeach

                                <button type="submit" class="btn btn-primary">Reservar</button>
                            </form>
                        @else
                            <p class="reserve-login">Inicia sessão para reservar este equipamento.</p>
                            <a href="{{ route('login') }}" class="btn btn-primary">Entrar</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
