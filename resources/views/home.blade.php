@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
    <section class="hero-section">
        <div class="hero-content">
            <h2 class="tagline">TECLADOS MECÁNICOS DE PRÓXIMA GENERACIÓN.</h2>
            <h1 class="product-title">LA VELOCIDAD ESTÁ EN TUS MANOS</h1>
            <p class="product-description">Explora nuestra gama de periféricos de alto rendimiento y domina cualquier escenario.</p>
            <a href="/productos" class="btn-cta">VER TODOS LOS TECLADOS</a>
            <a href="/contacto" class="btn-specs">HABLA CON NOSOTROS</a>
        </div>
        <div class="product-image">
            
        </div>
    </section>

    <section class="features-section">
        <div class="feature-card">
            <h3><a href="/productos"><span class="highlight">GAMA COMPLETA</span></a></h3>
            <p>Descubre nuestros switches ópticos y mecánicos de precisión.</p>
        </div>
        <div class="feature-card">
            <h3><a href="/contacto"><span class="highlight">SOPORTE PREMIUM</span></a></h3>
            <p>¿Tienes dudas? Contáctanos y te asistiremos de inmediato.</p>
        </div>
    </section>
@endsection