@extends('layouts.app')

@section('title', 'All Happy Odontologia - Dentista em Presidente Prudente | Harmonização Orofacial')
@section('description', 'All Happy Odontologia Integrada & Harmonização Orofacial em Presidente Prudente, SP. 5 estrelas no Google. Agende sua consulta: (11) 97123-3571.')
@section('keywords', 'dentista presidente prudente, harmonização orofacial presidente prudente, clínica odontológica sp, clareamento dental, implante dentário')
@section('og_title', 'All Happy Odontologia - Cuide do seu sorriso em Presidente Prudente')
@section('og_description', 'Odontologia Integrada & Harmonização Orofacial. Atendimento humanizado com especialistas. 5,0 ★ no Google. Agende já!')

@section('content')

<!-- HERO -->
<section class="hero">
    <div class="hero-overlay"></div>
    <div class="container hero-content">
        <span class="hero-badge"><i class="fas fa-star"></i> 5,0 no Google</span>
        <h1>Seu sorriso merece<br><span>cuidado especial</span></h1>
        <p>Odontologia Integrada & Harmonização Orofacial com atendimento humanizado em Presidente Prudente.</p>
        <div class="hero-actions">
            <a href="https://wa.me/5511971233571" target="_blank" class="btn btn-primary">
                <i class="fab fa-whatsapp"></i> Agendar Consulta
            </a>
            <a href="{{ route('servicos') }}" class="btn btn-outline">
                Nossos Serviços <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
    <div class="hero-scroll">
        <span></span>
    </div>
</section>

<!-- CARDS RÁPIDOS -->
<section class="quick-info">
    <div class="container">
        <div class="quick-grid">
            <div class="quick-card">
                <i class="fas fa-map-marker-alt"></i>
                <div>
                    <strong>Localização</strong>
                    <p>Av. Washington Luiz, 2445 - Sala 405<br>Jardim Paulista - Pres. Prudente/SP</p>
                </div>
            </div>
            <div class="quick-card">
                <i class="fas fa-clock"></i>
                <div>
                    <strong>Horário</strong>
                    <p>Segunda a Sexta<br>09:00 às 18:00</p>
                </div>
            </div>
            <div class="quick-card">
                <i class="fas fa-phone"></i>
                <div>
                    <strong>Telefone</strong>
                    <p>(11) 97123-3571<br>WhatsApp disponível</p>
                </div>
            </div>
            <div class="quick-card">
                <i class="fas fa-star"></i>
                <div>
                    <strong>Avaliação</strong>
                    <p>5,0 ★★★★★<br>no Google</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SOBRE -->
<section class="about section">
    <div class="container">
        <div class="about-grid">
            <div class="about-visual">
                <div class="about-img-wrap">
                    <div class="about-shape"></div>
                    <div class="about-icon-large"><i class="fas fa-tooth"></i></div>
                </div>
                <div class="about-badge-float">
                    <i class="fas fa-award"></i>
                    <span>Especialistas<br>em Harmonização</span>
                </div>
            </div>
            <div class="about-text">
                <span class="section-label">Sobre nós</span>
                <h2>All Happy Odontologia Integrada</h2>
                <p class="lead">Somos uma clínica odontológica especializada em tratamentos integrados e harmonização orofacial, com foco em um atendimento humano e personalizado.</p>
                <p>Localizada na Torre Empresarial Washington Luiz, em Presidente Prudente, nossa equipe de especialistas está pronta para lhe oferecer o melhor cuidado dental, unindo tecnologia de ponta e uma experiência acolhedora.</p>
                <ul class="about-list">
                    <li><i class="fas fa-check-circle"></i> Equipe de especialistas qualificados</li>
                    <li><i class="fas fa-check-circle"></i> Atendimento humanizado e personalizado</li>
                    <li><i class="fas fa-check-circle"></i> Harmonização Orofacial completa</li>
                    <li><i class="fas fa-check-circle"></i> Infraestrutura moderna e confortável</li>
                </ul>
                <a href="{{ route('contato') }}" class="btn btn-primary">Entre em Contato</a>
            </div>
        </div>
    </div>
</section>

<!-- SERVIÇOS (PRÉVIA) -->
<section class="services-preview section bg-light">
    <div class="container">
        <div class="section-header">
            <span class="section-label">O que oferecemos</span>
            <h2>Nossos Serviços</h2>
            <p>Tratamentos completos para um sorriso saudável e bonito</p>
        </div>
        <div class="services-grid">
            <div class="service-card">
                <div class="service-icon"><i class="fas fa-tooth"></i></div>
                <h3>Clínica Geral</h3>
                <p>Consultas, limpeza, restaurações e prevenção para manter sua saúde bucal em dia.</p>
            </div>
            <div class="service-card">
                <div class="service-icon"><i class="fas fa-magic"></i></div>
                <h3>Harmonização Orofacial</h3>
                <p>Procedimentos estéticos faciais para equilibrar e realçar a beleza natural do seu rosto.</p>
            </div>
            <div class="service-card">
                <div class="service-icon"><i class="fas fa-smile"></i></div>
                <h3>Ortodontia</h3>
                <p>Aparelhos convencionais e alinhadores invisíveis para um sorriso alinhado e harmonioso.</p>
            </div>
            <div class="service-card">
                <div class="service-icon"><i class="fas fa-star"></i></div>
                <h3>Estética Dental</h3>
                <p>Clareamento, facetas e lentes de contato dental para um sorriso mais branco e bonito.</p>
            </div>
            <div class="service-card">
                <div class="service-icon"><i class="fas fa-bolt"></i></div>
                <h3>Implantes</h3>
                <p>Reposição de dentes perdidos com implantes de titânio de alta qualidade e durabilidade.</p>
            </div>
            <div class="service-card">
                <div class="service-icon"><i class="fas fa-shield-alt"></i></div>
                <h3>Periodontia</h3>
                <p>Tratamento e prevenção de doenças da gengiva para garantir uma base saudável.</p>
            </div>
        </div>
        <div class="text-center mt-lg">
            <a href="{{ route('servicos') }}" class="btn btn-primary">Ver Todos os Serviços</a>
        </div>
    </div>
</section>

<!-- DEPOIMENTOS -->
<section class="testimonials section">
    <div class="container">
        <div class="section-header">
            <span class="section-label">O que dizem nossos pacientes</span>
            <h2>Depoimentos</h2>
            <div class="stars-header">
                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                <i class="fas fa-star"></i><i class="fas fa-star"></i>
                <span>5,0 no Google</span>
            </div>
        </div>
        <div class="testimonials-grid">
            <div class="testimonial-card">
                <div class="testimonial-stars">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    <i class="fas fa-star"></i><i class="fas fa-star"></i>
                </div>
                <p>"Ótimo profissional recomendo a todos!!!!!"</p>
                <div class="testimonial-author">
                    <div class="author-avatar"><i class="fas fa-user"></i></div>
                    <strong>Jakson Roberto</strong>
                </div>
            </div>
            <div class="testimonial-card featured">
                <div class="testimonial-stars">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    <i class="fas fa-star"></i><i class="fas fa-star"></i>
                </div>
                <p>"Obrigada, certamente voltaremos, já é o Dentista da minha família!"</p>
                <div class="testimonial-author">
                    <div class="author-avatar"><i class="fas fa-user"></i></div>
                    <strong>Cecilia Elastico</strong>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-stars">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    <i class="fas fa-star"></i><i class="fas fa-star"></i>
                </div>
                <p>"Recomendo com certeza."</p>
                <div class="testimonial-author">
                    <div class="author-avatar"><i class="fas fa-user"></i></div>
                    <strong>Ana Karina Freitas</strong>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta">
    <div class="container">
        <h2>Agende sua consulta hoje mesmo!</h2>
        <p>Nossa equipe está pronta para cuidar do seu sorriso com carinho e profissionalismo.</p>
        <a href="https://wa.me/5511971233571" target="_blank" class="btn btn-white">
            <i class="fab fa-whatsapp"></i> Agendar pelo WhatsApp
        </a>
    </div>
</section>

@endsection
