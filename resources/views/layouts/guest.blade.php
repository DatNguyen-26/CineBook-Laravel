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
    <body class="font-sans text-gray-900 antialiased" data-bs-theme="dark">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
            <div>
                <a href="/">
                    <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
