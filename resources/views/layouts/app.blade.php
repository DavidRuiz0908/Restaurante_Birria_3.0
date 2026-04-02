<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-light">
        <div class="min-h-screen bg-gray-100 dark:bg-gray-900">
            
            @include('layouts.navigation')

            @php
                $carrito = session('carrito', []);
                $totalArticulos = array_sum(array_column($carrito, 'cantidad'));
            @endphp

            @if(!request()->is('carrito') && !request()->is('cocina'))
            <div class="container pt-4 d-flex justify-content-end">
                <a href="{{ url('/carrito') }}" class="btn btn-warning position-relative fw-bold shadow-sm">
                    🛒 Ver Pedido
                    @if($totalArticulos > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            {{ $totalArticulos }}
                            <span class="visually-hidden">artículos en el carrito</span>
                        </span>
                    @endif
                </a>
            </div>
            @endif

            <main class="py-4">
                {{ $slot }}
            </main>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>