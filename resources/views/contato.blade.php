@extends('layouts.app')

@section('title', 'Contato - All Happy Odontologia | Agende sua Consulta em Presidente Prudente')
@section('description', 'Entre em contato com a All Happy Odontologia em Presidente Prudente. Agende sua consulta pelo WhatsApp (11) 97123-3571 ou preencha o formulário.')
@section('keywords', 'contato dentista presidente prudente, agendar consulta odontológica, All Happy Odontologia telefone')
@section('og_title', 'Fale com a All Happy Odontologia')
@section('og_description', 'Agende sua consulta em Presidente Prudente. Atendimento humanizado com especialistas em odontologia e harmonização orofacial.')

@section('content')

<!-- PAGE HERO -->
<section class="page-hero">
    <div class="container">
        <h1>Entre em Contato</h1>
        <p>Agende sua consulta ou tire suas dúvidas. Estamos aqui para ajudar!</p>
        <nav class="breadcrumb">
            <a href="{{ route('home') }}">Início</a>
            <span>/</span>
            <span>Contato</span>
        </nav>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="contact-grid">

            <!-- INFORMAÇÕES -->
            <div class="contact-info">
                <h2>Informações</h2>

                <div class="contact-item">
                    <div class="ci-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div>
                        <strong>Endereço</strong>
                        <p>Torre Empresarial Washington Luiz<br>
                        Av. Washington Luiz, 2445 - Sala 405<br>
                        Jardim Paulista - Pres. Prudente/SP<br>
                        CEP: 19023-450</p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="ci-icon"><i class="fas fa-phone"></i></div>
                    <div>
                        <strong>Telefone / WhatsApp</strong>
                        <p><a href="tel:+5511971233571">(11) 97123-3571</a></p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="ci-icon"><i class="fas fa-clock"></i></div>
                    <div>
                        <strong>Horário de Funcionamento</strong>
                        <p>Segunda a Sexta: 09:00 – 18:00<br>Sábados: Mediante agendamento</p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="ci-icon"><i class="fab fa-instagram"></i></div>
                    <div>
                        <strong>Instagram</strong>
                        <p><a href="https://www.instagram.com/happyodontologia/" target="_blank">@happyodontologia</a></p>
                    </div>
                </div>

                <a href="https://wa.me/5511971233571" target="_blank" class="btn btn-primary btn-whatsapp-cta">
                    <i class="fab fa-whatsapp"></i> Falar pelo WhatsApp
                </a>
            </div>

            <!-- FORMULÁRIO -->
            <div class="contact-form-wrap">
                <h2>Envie uma mensagem</h2>

                @if(session('sucesso'))
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> {{ session('sucesso') }}
                    </div>
                @endif

                <form action="{{ route('contato.enviar') }}" method="POST" class="contact-form" novalidate>
                    @csrf
                    {{-- Honeypot anti-spam: visível apenas para bots --}}
                    <div style="display:none" aria-hidden="true">
                        <input type="text" name="website" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="form-group">
                        <label for="nome">Nome completo *</label>
                        <input type="text" id="nome" name="nome" value="{{ old('nome') }}"
                               placeholder="Seu nome" required>
                        @error('nome')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">E-mail *</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                   placeholder="seu@email.com" required>
                            @error('email')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="telefone">Telefone</label>
                            <input type="tel" id="telefone" name="telefone" value="{{ old('telefone') }}"
                                   placeholder="(11) 99999-9999">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="mensagem">Mensagem *</label>
                        <textarea id="mensagem" name="mensagem" rows="5"
                                  placeholder="Descreva o que você precisa ou o serviço de interesse..." required>{{ old('mensagem') }}</textarea>
                        @error('mensagem')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-paper-plane"></i> Enviar Mensagem
                    </button>
                </form>
            </div>

        </div>

        <!-- MAPA -->
        <div class="map-wrap">
            <h2>Como nos encontrar</h2>
            <div class="map-container">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3698.5177!2d-51.3921!3d-22.1204!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2sAv.+Washington+Luiz%2C+2445+-+Jardim+Paulista%2C+Presidente+Prudente+-+SP!5e0!3m2!1spt!2sbr!4v1"
                    width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade" title="Localização All Happy Odontologia">
                </iframe>
            </div>
        </div>

    </div>
</section>

@endsection
