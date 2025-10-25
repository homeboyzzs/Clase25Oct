@extends('layouts.app')

@section('title', 'Productos')

@section('content')
<div class="product-grid">
        @foreach ($teclados as $teclado)
            <article class="product-card">
                <div class="product-img">
                    
                    @if ($teclado['imagen'])
                        <img src="{{ asset('img/' . $teclado['imagen']) }}" alt="{{ $teclado['nombre'] }}" class="product-thumbnail">
                    @else
                        <p>Imagen no disponible</p> {{-- Mensaje eror --}}
                    @endif
                </div>
                <h2>{{ $teclado['nombre'] }}</h2>
                </article>
        @endforeach
    </div>
@endsection
