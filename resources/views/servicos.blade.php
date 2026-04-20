@extends('layouts.app')

@section('title', 'Serviços Odontológicos em Presidente Prudente - All Happy Odontologia')
@section('description', 'Conheça nossos serviços: Clínica Geral, Harmonização Orofacial, Ortodontia, Implantes, Estética Dental, Periodontia e muito mais em Presidente Prudente/SP.')
@section('keywords', 'serviços odontológicos presidente prudente, harmonização orofacial, ortodontia, implante dentário, clareamento dental, periodontia')
@section('og_title', 'Serviços - All Happy Odontologia')
@section('og_description', 'Tratamentos completos para sua saúde bucal e estética dental em Presidente Prudente. Harmonização Orofacial, Implantes, Ortodontia e muito mais.')

@section('content')

<!-- PAGE HERO -->
<section class="page-hero">
    <div class="container">
        <h1>Nossos Serviços</h1>
        <p>Tratamentos completos para sua saúde bucal e estética dental</p>
        <nav class="breadcrumb">
            <a href="{{ route('home') }}">Início</a>
            <span>/</span>
            <span>Serviços</span>
        </nav>
    </div>
</section>

<!-- SERVIÇOS DETALHADOS -->
<section class="section">
    <div class="container">
        <div class="services-detail-grid">

            <div class="service-detail-card">
                <div class="sdc-icon"><i class="fas fa-tooth"></i></div>
                <div class="sdc-content">
                    <h3>Clínica Geral</h3>
                    <p>Cuidamos da sua saúde bucal de forma completa, oferecendo consultas preventivas, limpezas profissionais, restaurações estéticas e tratamentos de urgência.</p>
                    <ul>
                        <li>Consulta e avaliação</li>
                        <li>Limpeza e profilaxia</li>
                        <li>Restaurações (resina e porcelana)</li>
                        <li>Tratamento de urgência</li>
                        <li>Exodontia (extrações)</li>
                    </ul>
                </div>
            </div>

            <div class="service-detail-card highlight">
                <div class="sdc-icon"><i class="fas fa-magic"></i></div>
                <div class="sdc-content">
                    <h3>Harmonização Orofacial</h3>
                    <p>Nossa especialidade! Realizamos procedimentos estéticos faciais com técnicas modernas para equilibrar os traços do rosto e realçar a beleza natural.</p>
                    <ul>
                        <li>Aplicação de toxina botulínica</li>
                        <li>Preenchimento labial e facial</li>
                        <li>Bichectomia</li>
                        <li>Fios de sustentação</li>
                        <li>Skinbooster</li>
                    </ul>
                </div>
            </div>

            <div class="service-detail-card">
                <div class="sdc-icon"><i class="fas fa-smile"></i></div>
                <div class="sdc-content">
                    <h3>Ortodontia</h3>
                    <p>Corrija o alinhamento dos seus dentes e melhore a função mastigatória com os tratamentos ortodônticos mais modernos disponíveis.</p>
                    <ul>
                        <li>Aparelho metálico convencional</li>
                        <li>Aparelho estético (cerâmico/safira)</li>
                        <li>Alinhadores invisíveis</li>
                        <li>Contenção ortodôntica</li>
                        <li>Ortodontia interceptativa infantil</li>
                    </ul>
                </div>
            </div>

            <div class="service-detail-card">
                <div class="sdc-icon"><i class="fas fa-star"></i></div>
                <div class="sdc-content">
                    <h3>Estética Dental</h3>
                    <p>Transforme seu sorriso com nossos tratamentos estéticos de última geração, obtendo resultados naturais e duradouros.</p>
                    <ul>
                        <li>Clareamento dental (consultório e caseiro)</li>
                        <li>Facetas de porcelana</li>
                        <li>Lentes de contato dental</li>
                        <li>Resina composta direta e indireta</li>
                        <li>Gengivoplastia estética</li>
                    </ul>
                </div>
            </div>

            <div class="service-detail-card">
                <div class="sdc-icon"><i class="fas fa-bolt"></i></div>
                <div class="sdc-content">
                    <h3>Implantes Dentários</h3>
                    <p>Recupere sua mastigação, fala e autoestima com implantes de titânio de alta qualidade, a solução mais moderna para dentes perdidos.</p>
                    <ul>
                        <li>Implante unitário</li>
                        <li>Implante múltiplo</li>
                        <li>All-on-4 e All-on-6</li>
                        <li>Enxerto ósseo</li>
                        <li>Próteses sobre implante</li>
                    </ul>
                </div>
            </div>

            <div class="service-detail-card">
                <div class="sdc-icon"><i class="fas fa-shield-alt"></i></div>
                <div class="sdc-content">
                    <h3>Periodontia</h3>
                    <p>Tratamos e prevenimos doenças das gengivas, que são a base de um sorriso saudável. A saúde periodontal é fundamental para toda a sua saúde bucal.</p>
                    <ul>
                        <li>Raspagem e alisamento radicular</li>
                        <li>Tratamento de gengivite e periodontite</li>
                        <li>Cirurgia periodontal</li>
                        <li>Enxerto gengival</li>
                        <li>Manutenção periodontal</li>
                    </ul>
                </div>
            </div>

            <div class="service-detail-card">
                <div class="sdc-icon"><i class="fas fa-tooth"></i></div>
                <div class="sdc-content">
                    <h3>Endodontia</h3>
                    <p>Tratamento de canal com tecnologia e precisão para salvar dentes comprometidos, eliminando a dor e preservando sua estrutura dental.</p>
                    <ul>
                        <li>Tratamento de canal (adultos)</li>
                        <li>Retratamento endodôntico</li>
                        <li>Cirurgia parendodôntica</li>
                        <li>Urgência endodôntica</li>
                    </ul>
                </div>
            </div>

            <div class="service-detail-card">
                <div class="sdc-icon"><i class="fas fa-child"></i></div>
                <div class="sdc-content">
                    <h3>Odontopediatria</h3>
                    <p>Cuidados especializados para crianças, criando uma experiência positiva e garantindo a saúde bucal desde os primeiros anos de vida.</p>
                    <ul>
                        <li>Consulta e prevenção infantil</li>
                        <li>Tratamento de cárie em bebês e crianças</li>
                        <li>Selantes dentais</li>
                        <li>Aplicação de flúor</li>
                        <li>Orientação aos pais</li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta">
    <div class="container">
        <h2>Pronto para transformar seu sorriso?</h2>
        <p>Agende uma consulta e descubra o tratamento ideal para você.</p>
        <a href="https://wa.me/5511971233571" target="_blank" class="btn btn-white">
            <i class="fab fa-whatsapp"></i> Agendar pelo WhatsApp
        </a>
    </div>
</section>

@endsection
