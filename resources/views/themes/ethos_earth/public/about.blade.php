@extends('layouts.public')

@section('meta_title', 'Sobre Nosotros - ' . ($agency->name ?? 'Young Travel'))
@section('meta_description', 'Conoce nuestra historia, equipo y compromiso con el turismo responsable.')
@section('og_title', 'Sobre Nosotros | ' . ($agency->name ?? 'Young Travel'))

@section('content')
    <section class="page-header">
        <div class="container">
            <p class="page-header__breadcrumb"><a href="{{ url('/') }}">Inicio</a> <span class="breadcrumb__sep">/</span> Sobre Nosotros</p>
            <h1 class="page-header__title">Sobre Nosotros</h1>
            <p class="page-header__subtitle">Conoce la historia y el equipo detrÃ¡s de cada experiencia de viaje.</p>
        </div>
    </section>

    {{-- About --}}
    <section class="section-sm">
        <div class="container">
            <div class="editorial">
                <h2>Quiénes Somos</h2>
                <p>{{ $agency->about ?? 'Somos profesionales dedicados al sector turismo, con formación académica y licenciatura en ciencias administrativas, turismo y hotelería.' }}</p>
            </div>
        </div>
    </section>

    {{-- Mission & Vision --}}
    <section class="section bg-surface-low">
        <div class="container">
            <div class="grid grid--2">
                <div class="editorial">
                    <span class="material-symbols-outlined" style="font-size:3rem;color:var(--ee-primary);margin-bottom:1rem;">ads_click</span>
                    <h2>Misión</h2>
                    <p>{{ $settings['mission'] ?? 'Brindar una atención personalizada que permita a cada visitante vivir una experiencia única e inolvidable. Contamos con un equipo altamente capacitado en el área de guiado turístico y atención al cliente, comprometido con el bienestar y la satisfacción de nuestros pasajeros.' }}</p>
                </div>
                <div class="editorial">
                    <span class="material-symbols-outlined" style="font-size:3rem;color:var(--ee-primary);margin-bottom:1rem;">visibility</span>
                    <h2>Visión</h2>
                    <p>{{ $settings['vision'] ?? 'Ser una empresa de turismo reconocida a nivel nacional e internacional por la excelencia de nuestro servicio.' }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Trust badges --}}
    <section class="trust-bar">
        <div class="container">
            <div class="trust-bar__inner">
                <div class="trust-bar__item"><span class="material-symbols-outlined">verified</span><span>Profesionales Certificados</span></div>
                <div class="trust-bar__item"><span class="material-symbols-outlined">security</span><span>Seguridad y Confianza</span></div>
                <div class="trust-bar__item"><span class="material-symbols-outlined">groups</span><span>Atención Personalizada</span></div>
                <div class="trust-bar__item"><span class="material-symbols-outlined">star</span><span>Turismo Responsable</span></div>
            </div>
        </div>
    </section>

    {{-- Team --}}
    @if(isset($team) && $team && count($team) > 0)
    <section class="section">
        <div class="container">
            <div class="section-header">
                <span class="section-header__tag">Equipo</span>
                <h2 class="section-header__title">Las Personas DetrÃ¡s del Viaje</h2>
                <p class="section-header__subtitle">Un equipo apasionado por crear experiencias inolvidables.</p>
            </div>
            <div class="grid grid--4">
                @foreach($team as $member)
                <div class="team-card">
                    <div class="team-card__photo">
                        @if($member['photo'])
                            <img src="{{ asset('storage/' . $member['photo']) }}" alt="{{ $member['name'] }}">
                        @else
                            {{ strtoupper(substr($member['name'], 0, 1)) }}
                        @endif
                    </div>
                    <h3 class="team-card__name">{{ $member['name'] }}</h3>
                    <p class="team-card__role">{{ $member['position'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- CTA --}}
    <section class="section bg-primary">
        <div class="container text-center">
            <h2 class="section-header__title text-white">Hablemos de tu PrÃ³ximo Viaje</h2>
            <p class="text-lg text-white mb-lg" style="opacity:0.85;max-width:48rem;margin:0 auto 3rem;">Estamos aquÃ­ para ayudarte a diseÃ±ar la experiencia perfecta para tu grupo.</p>
            <a href="{{ url('/contacto') }}" class="btn btn--accent btn--lg btn--pill">
                <span class="material-symbols-outlined">mail</span> ContÃ¡ctanos
            </a>
        </div>
    </section>
@endsection
