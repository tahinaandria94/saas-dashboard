<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Sublytic') }}</title>
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=block" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-slate-900">
        <div class="min-h-screen bg-slate-50" x-data="{ sidebarOpen: false }">
            @include('layouts.navigation')

            <div class="min-h-screen lg:pl-64">
                <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/95 backdrop-blur">
                    <div class="flex h-16 items-center justify-between px-4 sm:px-6 lg:px-8">
                        <div class="flex items-center gap-3">
                            <button type="button" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 text-slate-600 lg:hidden" @click="sidebarOpen = true" aria-label="Ouvrir le menu">
                                <x-material-icon name="menu" class="h-5 w-5" />
                            </button>
                            <a href="{{ route('dashboard') }}" class="flex items-center" aria-label="Sublytic, tableau de bord">
                                <x-application-logo class="h-11 w-auto" />
                            </a>
                        </div>

                        <div class="flex items-center gap-3">
                            <span class="hidden text-sm font-medium text-slate-600 sm:block">{{ Auth::user()->name }}</span>
                            <a href="{{ route('profile.edit') }}" class="flex h-10 w-10 items-center justify-center overflow-hidden rounded-full bg-indigo-100 text-sm font-semibold text-indigo-700 ring-2 ring-white" aria-label="Profil de {{ Auth::user()->name }}">
                                @if (Auth::user()->profile_photo_path)
                                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url(Auth::user()->profile_photo_path) }}" alt="" class="h-full w-full object-cover">
                                @else
                                    {{ mb_substr(Auth::user()->name, 0, 1) }}
                                @endif
                            </a>
                        </div>
                    </div>
                </header>

                @isset($header)
                    <div class="border-b border-slate-200 bg-white px-4 py-5 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                @endisset

                <main>
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
