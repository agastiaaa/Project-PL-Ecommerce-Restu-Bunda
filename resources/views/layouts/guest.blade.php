<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Restu Bunda Snack') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center bg-[#F1F1F1] antialiased">
    <div class="w-full max-w-sm mx-auto px-4 py-10">
        {{-- Unified Card Container --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            {{-- Header Logo (terhubung ke kontainer form) --}}
            <div class="px-8 py-6 border-b border-gray-100 bg-gradient-to-b from-[#F1BC36]/10 to-white">
                <a href="{{ route('home') }}" class="flex justify-center">
                    <img src="{{ asset('images/logo1.png') }}" alt="Restu Bunda Snack"
                        class="h-14 object-contain drop-shadow-sm">
                </a>
            </div>

            {{-- Form Content --}}
            <div class="px-8 py-7">
                {{ $slot }}
            </div>
        </div>
    </div>
</body>

</html>
