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

@php
    $prevUrl = url()->previous();
    $isAuthOrSame = !$prevUrl || $prevUrl === url()->current() || str_contains($prevUrl, '/login') || str_contains($prevUrl, '/register');
    $backUrl = $isAuthOrSame ? route('home') : $prevUrl;
@endphp

<body class="min-h-screen flex items-center justify-center bg-[#F1F1F1] antialiased">
    <div class="w-full max-w-sm mx-auto px-4 py-10">
        {{-- Unified Card Container --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            {{-- Header Logo & Tombol Back (terhubung ke kontainer form) --}}
            <div class="px-8 pt-5 pb-5 border-b border-gray-100 bg-gradient-to-b from-[#F1BC36]/10 to-white">
                <div class="flex items-center justify-between mb-3">
                    <a href="{{ $backUrl }}"
                        class="inline-flex items-center gap-1.5 text-xs font-semibold text-gray-500 hover:text-gray-900 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 19l-7-7 7-7" />
                        </svg>
                        <span>Kembali</span>
                    </a>
                </div>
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
