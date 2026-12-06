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
        <link href="{{ asset('css/cinebook.css') }}" rel="stylesheet">
        <style>
            .bg-gray-100 { background:#090a0f!important; }
            .bg-white { background:#12141c!important; color:#f5f5f7!important; }
            .text-gray-900 { color:#f5f5f7!important; }
            .text-gray-500,.text-gray-600 { color:#a7a9b3!important; }
            .border-gray-200,.border-gray-300 { border-color:rgba(255,255,255,.12)!important; }
            input,select,textarea { background-color:#11131b!important; border-color:#30323e!important; color:#f5f5f7!important; }
            a { color:#ff7788; }
        </style>
    </head>
    <body class="font-sans antialiased" data-bs-theme="dark">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
