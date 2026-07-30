@extends('layouts.public')

@section('meta_title', 'Preguntas Frecuentes - ' . ($agency->name ?? 'Young Travel'))
@section('meta_description', 'Resuelve tus dudas sobre nuestros viajes, reservas y polÃ­ticas.')
@section('og_title', 'Preguntas Frecuentes | ' . ($agency->name ?? 'Young Travel'))

@section('content')
    <section class="page-header">
        <div class="container">
            <p class="page-header__breadcrumb"><a href="{{ url('/') }}">Inicio</a> <span class="breadcrumb__sep">/</span> FAQ</p>
            <h1 class="page-header__title">Preguntas Frecuentes</h1>
            <p class="page-header__subtitle">Resolvemos las dudas mÃ¡s habituales sobre nuestros viajes.</p>
        </div>
    </section>

    @if($faqs && $faqs->count() > 0)
    <section class="section">
        <div class="container container-sm">
            <div class="accordion">
                @foreach($faqs as $faq)
                <div class="faq-item">
                    <button type="button" class="faq-item__question">
                        <span>{{ $faq->question }}</span>
                        <span class="material-symbols-outlined faq-item__icon">add</span>
                    </button>
                    <div class="faq-item__answer">
                        <div class="faq-item__answer-inner">{!! $faq->answer !!}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @else
    <section class="section">
        <div class="container">
            <div class="empty-state">
                <div class="empty-state__icon"><span class="material-symbols-outlined">help</span></div>
                <h2 class="empty-state__title">Sin preguntas todavÃ­a</h2>
                <p class="empty-state__text">AÃºn no hemos publicado preguntas frecuentes. Si tienes alguna duda, no dudes en contactarnos directamente.</p>
                <a href="{{ url('/contacto') }}" class="btn btn--primary btn--pill">ContÃ¡ctanos</a>
            </div>
        </div>
    </section>
    @endif

    {{-- Contact CTA --}}
    <section class="section bg-surface-low">
        <div class="container text-center">
            <h2 class="section-header__title">Â¿No encuentras tu respuesta?</h2>
            <p class="section-header__subtitle">Estamos aquÃ­ para ayudarte con cualquier consulta.</p>
            <a href="{{ url('/contacto') }}" class="btn btn--primary btn--lg btn--pill mt-md">
                <span class="material-symbols-outlined">mail</span> ContÃ¡ctanos
            </a>
        </div>
    </section>
@endsection
