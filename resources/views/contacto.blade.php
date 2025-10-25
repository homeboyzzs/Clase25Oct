@extends('layouts.app')

@section('title', 'Contacto')

@section('content')
    <div class="contact-container">
        <h1>¿Tienes alguna pregunta? <span class="highlight">Hablemos</span>.</h1>
        <p class="subtitle">Utiliza el formulario para enviarnos un mensaje. Nuestro equipo responderá en 24 horas.</p>

        <form action="#" method="POST" class="contact-form">
            <div class="form-group">
                <label for="name">Nombre Completo</label>
                <input type="text" id="name" name="name" required>
            </div>
            
            <div class="form-group">
                <label for="email">Correo Electrónico</label>
                <input type="email" id="email" name="email" required>
            </div>
            
            <div class="form-group">
                <label for="message">Mensaje</label>
                <textarea id="message" name="message" rows="5" required></textarea>
            </div>
            
            <button type="submit" class="btn-cta submit-btn">Enviar Mensaje</button>
        </form>
    </div>
@endsection