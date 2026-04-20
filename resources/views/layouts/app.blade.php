<!DOCTYPE html>
<html lang="pt-BR" prefix="og: https://ogp.me/ns#">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    {{-- SEO Principal --}}
    <title>@yield('title', 'All Happy Odontologia - Presidente Prudente/SP')</title>
    <meta name="description" content="@yield('description', 'All Happy Odontologia Integrada & Harmonização Orofacial em Presidente Prudente, SP. Atendimento humanizado com especialistas. Agende sua consulta!')">
    <meta name="keywords" content="@yield('keywords', 'dentista presidente prudente, odontologia, harmonização orofacial, clareamento dental, implante dentário, ortodontia, clínica odontológica SP')">
    <meta name="author" content="All Happy Odontologia">
    <meta name="robots" content="@yield('robots', 'index, follow')">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph (Facebook, WhatsApp, LinkedIn) --}}
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="All Happy Odontologia">
    <meta property="og:title" content="@yield('og_title', yield('title', 'All Happy Odontologia'))">
    <meta property="og:description" content="@yield('og_description', yield('description', 'Odontologia Integrada & Harmonização Orofacial em Presidente Prudente, SP.'))">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="@yield('og_image', asset('images/og-image.jpg'))">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="All Happy Odontologia - Presidente Prudente">
    <meta property="og:locale" content="pt_BR">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('twitter_title', yield('title', 'All Happy Odontologia'))">
    <meta name="twitter:description" content="@yield('twitter_description', yield('description', 'Odontologia Integrada & Harmonização Orofacial em Presidente Prudente, SP.'))">
    <meta name="twitter:image" content="@yield('og_image', asset('images/og-image.jpg'))">

    {{-- Geo / Local SEO --}}
    <meta name="geo.region" content="BR-SP">
    <meta name="geo.placename" content="Presidente Prudente">
    <meta name="geo.position" content="-22.1204;-51.3921">
    <meta name="ICBM" content="-22.1204, -51.3921">

    {{-- Schema.org LocalBusiness (Dentist) --}}
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Dentist",
        "name": "All Happy Odontologia",
        "description": "All Happy Odontologia Integrada & Harmonização Orofacial. Atendimentos humanizados com equipe de especialistas.",
        "url": "{{ url('/') }}",
        "telephone": "+55-11-97123-3571",
        "priceRange": "$$",
        "image": "{{ asset('images/og-image.jpg') }}",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "Av. Washington Luiz, 2445 - Sala 405",
            "addressLocality": "Presidente Prudente",
            "addressRegion": "SP",
            "postalCode": "19023-450",
            "addressCountry": "BR"
        },
        "geo": {
            "@type": "GeoCoordinates",
            "latitude": -22.1204,
            "longitude": -51.3921
        },
        "openingHoursSpecification": [
            {
                "@type": "OpeningHoursSpecification",
                "dayOfWeek": ["Monday","Tuesday","Wednesday","Thursday","Friday"],
                "opens": "09:00",
                "closes": "18:00"
            }
        ],
        "aggregateRating": {
            "@type": "AggregateRating",
            "ratingValue": "5.0",
            "reviewCount": "8",
            "bestRating": "5"
        },
        "review": [
            {
                "@type": "Review",
                "author": {"@type": "Person", "name": "Jakson Roberto"},
                "reviewRating": {"@type": "Rating", "ratingValue": "5"},
                "reviewBody": "Ótimo profissional recomendo a todos!!!!!"
            },
            {
                "@type": "Review",
                "author": {"@type": "Person", "name": "Cecilia Elastico"},
                "reviewRating": {"@type": "Rating", "ratingValue": "5"},
                "reviewBody": "Obrigada, certamente voltaremos, já é o Dentista da minha família!"
            },
            {
                "@type": "Review",
                "author": {"@type": "Person", "name": "Ana Karina Freitas"},
                "reviewRating": {"@type": "Rating", "ratingValue": "5"},
                "reviewBody": "Recomendo com certeza."
            }
        ],
        "sameAs": [
            "https://www.instagram.com/happyodontologia/"
        ]
    }
    </script>

    @yield('schema')

    {{-- Favicon --}}
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <meta name="theme-color" content="#1a7abf">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
          integrity="sha512-Avb2QiuDEEvB4bZJYdft2mNjVShBftLdPG8FJ0V7irTLQ8Uo0qcPxh4Plh7eqjn2vx/9dMNwVNxPRAtxUrJA=="
          crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    @yield('styles')
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar" id="navbar" role="navigation" aria-label="Menu principal">
        <div class="container">
            <a href="{{ route('home') }}" class="navbar-brand" aria-label="All Happy Odontologia - Início">
                <span class="brand-icon" aria-hidden="true"><i class="fas fa-tooth"></i></span>
                <span class="brand-text">All Happy <small>Odontologia</small></span>
            </a>
            <button class="navbar-toggle" id="navToggle" aria-label="Abrir menu" aria-expanded="false" aria-controls="navMenu">
                <span aria-hidden="true"></span>
                <span aria-hidden="true"></span>
                <span aria-hidden="true"></span>
            </button>
            <ul class="navbar-menu" id="navMenu" role="menubar">
                <li role="none"><a href="{{ route('home') }}" role="menuitem" class="{{ request()->routeIs('home') ? 'active' : '' }}" @if(request()->routeIs('home')) aria-current="page" @endif>Início</a></li>
                <li role="none"><a href="{{ route('servicos') }}" role="menuitem" class="{{ request()->routeIs('servicos') ? 'active' : '' }}" @if(request()->routeIs('servicos')) aria-current="page" @endif>Serviços</a></li>
                <li role="none"><a href="{{ route('contato') }}" role="menuitem" class="{{ request()->routeIs('contato') ? 'active' : '' }}" @if(request()->routeIs('contato')) aria-current="page" @endif>Contato</a></li>
                <li role="none">
                    <a href="https://wa.me/5511971233571" target="_blank" rel="noopener noreferrer"
                       class="btn-whatsapp" role="menuitem" aria-label="Agendar consulta pelo WhatsApp (abre em nova aba)">
                        <i class="fab fa-whatsapp" aria-hidden="true"></i> Agendar
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- CONTEÚDO -->
    <main id="main-content">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="footer" role="contentinfo">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <span class="brand-icon" aria-hidden="true"><i class="fas fa-tooth"></i></span>
                    <h3>All Happy Odontologia</h3>
                    <p>Odontologia Integrada &amp; Harmonização Orofacial. Atendimentos humanizados com uma equipe de especialistas.</p>
                    <a href="https://www.instagram.com/happyodontologia/" target="_blank" rel="noopener noreferrer"
                       class="social-link" aria-label="Instagram All Happy Odontologia (abre em nova aba)">
                        <i class="fab fa-instagram" aria-hidden="true"></i> @happyodontologia
                    </a>
                </div>
                <div class="footer-links">
                    <h4>Navegação</h4>
                    <nav aria-label="Links do rodapé">
                        <ul>
                            <li><a href="{{ route('home') }}">Início</a></li>
                            <li><a href="{{ route('servicos') }}">Serviços</a></li>
                            <li><a href="{{ route('contato') }}">Contato</a></li>
                            <li><a href="{{ route('sitemap') }}">Sitemap</a></li>
                        </ul>
                    </nav>
                </div>
                <div class="footer-contact">
                    <h4>Contato</h4>
                    <address>
                        <ul>
                            <li><i class="fas fa-phone" aria-hidden="true"></i> <a href="tel:+5511971233571">(11) 97123-3571</a></li>
                            <li><i class="fas fa-map-marker-alt" aria-hidden="true"></i> Av. Washington Luiz, 2445 - Sala 405</li>
                            <li><i class="fas fa-building" aria-hidden="true"></i> Torre Empresarial Washington Luiz</li>
                            <li><i class="fas fa-city" aria-hidden="true"></i> Jardim Paulista - Pres. Prudente/SP</li>
                            <li><i class="fas fa-clock" aria-hidden="true"></i> <time>Seg–Sex: 09:00 às 18:00</time></li>
                        </ul>
                    </address>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} All Happy Odontologia. Todos os direitos reservados.</p>
            </div>
        </div>
    </footer>

    <!-- BOTÃO WHATSAPP FLUTUANTE -->
    <a href="https://wa.me/5511971233571" target="_blank" rel="noopener noreferrer"
       class="whatsapp-float" title="Fale conosco no WhatsApp" aria-label="Fale conosco pelo WhatsApp (abre em nova aba)">
        <i class="fab fa-whatsapp" aria-hidden="true"></i>
    </a>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
