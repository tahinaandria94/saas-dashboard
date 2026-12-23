<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Sublytic') }}</title>
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=block" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-white font-sans antialiased text-slate-900">
        <div class="min-h-screen lg:grid lg:grid-cols-[1.02fr_0.98fr]">
            <aside class="relative hidden min-h-screen overflow-hidden bg-[#080d1b] px-10 py-10 text-white lg:flex lg:flex-col lg:justify-between xl:px-16">
                <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_75%_25%,rgba(37,99,235,0.3),transparent_38%),radial-gradient(ellipse_at_5%_90%,rgba(79,70,229,0.22),transparent_42%)]"></div>
                <div class="absolute -right-36 top-28 h-[30rem] w-[30rem] rounded-full border border-white/5"></div>
                <div class="absolute -right-12 top-52 h-80 w-80 rounded-full border border-white/5"></div>

                <a href="{{ route('home') }}" class="relative z-10 inline-flex w-fit items-center rounded-xl bg-white px-2 py-1">
                    <x-application-logo class="h-12 w-auto"/>
                </a>

                <div class="relative z-10 max-w-xl py-12">
                    <span class="inline-flex items-center gap-2 rounded-full border border-blue-400/20 bg-blue-400/10 px-3 py-1.5 text-xs font-semibold tracking-wide text-blue-200">
                        <span class="h-1.5 w-1.5 rounded-full bg-blue-400"></span>
                        VOTRE ACTIVITÉ, EN CLAIR
                    </span>
                    <h1 class="mt-7 text-4xl font-semibold leading-tight tracking-tight xl:text-5xl">
                        Chaque abonnement raconte une histoire.
                        <span class="text-blue-300">Sublytic vous aide à la lire.</span>
                    </h1>
                    <p class="mt-5 max-w-lg text-base leading-7 text-slate-300">
                        Revenus récurrents, clients et tendances réunis dans un espace clair, prêt à vous accompagner.
                    </p>

                    <div class="mt-10 max-w-md rounded-2xl border border-white/10 bg-white/[0.05] p-5 backdrop-blur">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-xs font-medium text-slate-400">Votre performance, en un regard</p>
                                <p class="mt-2 text-2xl font-semibold">MRR <span class="text-blue-300">↗</span></p>
                            </div>
                            <span class="rounded-lg bg-emerald-400/10 px-2.5 py-1 text-xs font-semibold text-emerald-300">En direct</span>
                        </div>
                        <div class="mt-5 flex h-24 items-end gap-2">
                            @foreach ([35, 44, 39, 61, 55, 74, 67, 94, 82, 100] as $height)
                                <span class="flex-1 rounded-t-sm bg-gradient-to-t from-blue-700 to-sky-300 opacity-90" style="height: {{ $height }}%"></span>
                            @endforeach
                        </div>
                        <div class="mt-3 flex items-center justify-between border-t border-white/10 pt-3 text-xs text-slate-400">
                            <span>Abonnements actifs</span><span class="font-semibold text-white">Toujours à jour</span>
                        </div>
                    </div>
                </div>

                <x-site-copyright class="relative z-10 text-slate-400" />
            </aside>

            <main class="flex min-h-screen flex-col px-5 py-6 sm:px-10 lg:px-14 xl:px-20">
                <header class="flex items-center justify-between">
                    <a href="{{ route('home') }}" class="inline-flex items-center lg:invisible">
                        <x-application-logo class="h-10 w-auto"/>
                    </a>
                    <a href="{{ route('home') }}" class="ml-auto text-sm font-medium text-slate-500 transition hover:text-blue-600">Retour à l’accueil</a>
                </header>

                <section class="mx-auto flex w-full max-w-md flex-1 flex-col justify-center py-12">
                    {{ $slot }}
                </section>

                <footer class="py-4 text-center text-xs text-slate-400">
                    Une expérience Sublytic · Vos données, votre visibilité.
                </footer>
            </main>
        </div>
    </body>
</html>
