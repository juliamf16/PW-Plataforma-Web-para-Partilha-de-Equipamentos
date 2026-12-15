@extends('layouts.main')

@section('content')
    <section class="page">
        <div class="container">
            <h1 class="page-title">Contatos</h1>

            <div class="contact-layout">
                <section class="panel">
                    <h2>Fale connosco</h2>
                    <ul class="contact-list">
                        <li><strong>Email</strong> <a href="mailto:info@lendly.pt">info@lendly.pt</a></li>
                        <li><strong>Telefone</strong> +351 296 000 000</li>
                        <li><strong>Morada</strong> Rua Mãe de Deus, 10, Ponta Delgada</li>
                    </ul>
                </section>

                <section class="panel">
                    <h2>Envie-nos uma mensagem</h2>
                    <form action="#" method="POST">
                        @csrf

                        <div class="form-group">
                            <label for="nome">Nome</label>
                            <input type="text" id="nome" name="nome" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" required>
                        </div>

                        <div class="form-group">
                            <label for="mensagem">Mensagem</label>
                            <textarea id="mensagem" name="mensagem" rows="5" required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">Enviar</button>
                    </form>
                </section>
            </div>
        </div>
    </section>
@endsection
