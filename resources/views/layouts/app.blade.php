<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-100 min-h-screen flex flex-col w-full">
        <div class="w-full flex-grow flex flex-col">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow w-full">
                    <div class="mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="w-full flex-grow">
                <div class="mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
                    {{ $slot }}
                </div>
            </main>
        </div>
        
        <!-- Footer: Admin/Service Provider (Slim) or Customer (Full) -->
        @if(auth()->check() && in_array(auth()->user()->role, ['admin', 'service_provider']))
            <x-footer-admin />
        @else
            <x-footer-customer />
        @endif
    </body>
</html>
