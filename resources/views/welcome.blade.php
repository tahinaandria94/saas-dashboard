<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="Sublytic rassemble vos abonnements, vos revenus récurrents et vos indicateurs clés dans un seul tableau de bord.">
        <title>Sublytic — L'intelligence de vos revenus récurrents</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-white font-sans antialiased text-slate-900">
        <div x-data="{ menuOpen: false }" class="overflow-hidden">
            <header class="relative z-20 border-b border-slate-200/80 bg-white/90 backdrop-blur">
                <nav class="mx-auto flex h-20 max-w-7xl items-center justify-between px-5 sm:px-8" aria-label="Navigation principale">
                    <a href="{{ route('home') }}" class="flex items-center gap-3" aria-label="Sublytic, accueil">
                        <x-application-logo class="h-10 w-10" />
                        <span class="text-xl font-bold tracking-tight text-slate-950">Sublytic<span class="text-blue-600">.</span></span>
                    </a>

                    <div class="hidden items-center gap-8 md:flex">
                        <a href="#fonctionnalites" class="text-sm font-medium text-slate-600 transition hover:text-blue-600">Fonctionnalités</a>
                        <a href="#comment-ca-marche" class="text-sm font-medium text-slate-600 transition hover:text-blue-600">Comment ça marche</a>
                        <a href="#pourquoi-sublytic" class="text-sm font-medium text-slate-600 transition hover:text-blue-600">Pourquoi Sublytic</a>
                    </div>

                    <div class="hidden items-center gap-3 md:flex">
                        @auth
                            <a href="{{ route('dashboard') }}" class="rounded-xl bg-slate-950 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">Ouvrir mon espace</a>
                        @else
                            <a href="{{ route('login') }}" class="px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:text-blue-600">Connexion</a>
                            <a href="{{ route('register') }}" class="rounded-xl bg-slate-950 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">Créer mon espace <span aria-hidden="true">→</span></a>
                        @endauth
                    </div>

                    <button type="button" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 text-slate-700 md:hidden" @click="menuOpen = !menuOpen" :aria-expanded="menuOpen.toString()" aria-label="Ouvrir la navigation">
                        <svg x-show="!menuOpen" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16" stroke-width="1.8" stroke-linecap="round"/></svg>
                        <svg x-cloak x-show="menuOpen" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18" stroke-width="1.8" stroke-linecap="round"/></svg>
                    </button>
                </nav>

                <div x-cloak x-show="menuOpen" x-transition class="border-t border-slate-100 bg-white px-5 py-4 md:hidden">
                    <div class="mx-auto flex max-w-7xl flex-col gap-1">
                        <a @click="menuOpen = false" href="#fonctionnalites" class="rounded-lg px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">Fonctionnalités</a>
                        <a @click="menuOpen = false" href="#comment-ca-marche" class="rounded-lg px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">Comment ça marche</a>
                        @auth
                            <a href="{{ route('dashboard') }}" class="mt-2 rounded-xl bg-slate-950 px-4 py-3 text-center text-sm font-semibold text-white">Ouvrir mon espace</a>
                        @else
                            <div class="mt-2 grid grid-cols-2 gap-3">
                                <a href="{{ route('login') }}" class="rounded-xl border border-slate-200 px-4 py-3 text-center text-sm font-semibold text-slate-700">Connexion</a>
                                <a href="{{ route('register') }}" class="rounded-xl bg-blue-600 px-4 py-3 text-center text-sm font-semibold text-white">Créer mon espace</a>
                            </div>
                        @endauth
                    </div>
                </div>
            </header>

            <main>
                <section class="relative isolate overflow-hidden bg-[#080d1b]">
                    <div class="absolute inset-0 -z-10 bg-[radial-gradient(ellipse_at_75%_30%,rgba(37,99,235,0.28),transparent_38%),radial-gradient(ellipse_at_10%_85%,rgba(79,70,229,0.2),transparent_38%)]"></div>
                    <div class="absolute -right-32 top-12 -z-10 h-96 w-96 rounded-full border border-white/5"></div>
                    <div class="absolute -right-12 top-32 -z-10 h-64 w-64 rounded-full border border-white/5"></div>

                    <div class="mx-auto grid max-w-7xl items-center gap-14 px-5 py-20 sm:px-8 sm:py-28 lg:grid-cols-[0.88fr_1.12fr] lg:gap-10 lg:py-32">
                        <div class="max-w-2xl">
                            <span class="inline-flex items-center gap-2 rounded-full border border-blue-400/20 bg-blue-400/10 px-3.5 py-1.5 text-xs font-semibold tracking-wide text-blue-200">
                                <span class="h-1.5 w-1.5 rounded-full bg-blue-400"></span>
                                LA CLARTÉ DANS VOS REVENUS RÉCURRENTS
                            </span>
                            <h1 class="mt-7 text-4xl font-semibold leading-[1.08] tracking-tight text-white sm:text-5xl lg:text-6xl">
                                Vos abonnements.<br>
                                <span class="bg-gradient-to-r from-blue-400 via-sky-300 to-indigo-300 bg-clip-text text-transparent">En pleine visibilité.</span>
                            </h1>
                            <p class="mt-6 max-w-xl text-lg leading-8 text-slate-300">
                                MRR, résiliations, clients et offres : rassemblez les chiffres qui font grandir votre activité dans un tableau de bord pensé pour décider.
                            </p>
                            <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                                @auth
                                    <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-blue-950/40 transition hover:bg-blue-500">
                                        Accéder au tableau de bord <span aria-hidden="true">→</span>
                                    </a>
                                @else
                                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-blue-950/40 transition hover:bg-blue-500">
                                        Commencer gratuitement <span aria-hidden="true">→</span>
                                    </a>
                                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-xl border border-white/15 px-6 py-3.5 text-sm font-semibold text-white transition hover:border-white/30 hover:bg-white/5">
                                        J’ai déjà un compte
                                    </a>
                                @endauth
                            </div>
                            <div class="mt-8 flex flex-wrap items-center gap-x-6 gap-y-3 text-xs font-medium text-slate-400">
                                <span class="inline-flex items-center gap-2"><svg class="h-4 w-4 text-emerald-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.704 5.29a1 1 0 0 1 .006 1.414l-7.25 7.31a1 1 0 0 1-1.42.002L3.29 9.266a1 1 0 1 1 1.42-1.412l4.04 4.06 6.54-6.618a1 1 0 0 1 1.414-.006Z" clip-rule="evenodd"/></svg>Indicateurs lisibles</span>
                                <span class="inline-flex items-center gap-2"><svg class="h-4 w-4 text-emerald-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.704 5.29a1 1 0 0 1 .006 1.414l-7.25 7.31a1 1 0 0 1-1.42.002L3.29 9.266a1 1 0 1 1 1.42-1.412l4.04 4.06 6.54-6.618a1 1 0 0 1 1.414-.006Z" clip-rule="evenodd"/></svg>Filtres en un clic</span>
                                <span class="inline-flex items-center gap-2"><svg class="h-4 w-4 text-emerald-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.704 5.29a1 1 0 0 1 .006 1.414l-7.25 7.31a1 1 0 0 1-1.42.002L3.29 9.266a1 1 0 1 1 1.42-1.412l4.04 4.06 6.54-6.618a1 1 0 0 1 1.414-.006Z" clip-rule="evenodd"/></svg>Export CSV prêt à l’emploi</span>
                            </div>
                        </div>

                        <div class="relative mx-auto w-full max-w-2xl">
                            <div class="absolute -inset-4 rounded-[2rem] bg-blue-500/10 blur-2xl"></div>
                            <div class="relative overflow-hidden rounded-2xl border border-white/10 bg-[#0f172a] shadow-2xl shadow-black/40">
                                <div class="flex items-center justify-between border-b border-white/10 px-5 py-4">
                                    <div class="flex items-center gap-2">
                                        <span class="h-2.5 w-2.5 rounded-full bg-rose-400/80"></span>
                                        <span class="h-2.5 w-2.5 rounded-full bg-amber-300/80"></span>
                                        <span class="h-2.5 w-2.5 rounded-full bg-emerald-400/80"></span>
                                    </div>
                                    <span class="text-xs font-medium text-slate-400">Aperçu de démonstration</span>
                                    <span class="h-5 w-12"></span>
                                </div>
                                <div class="grid grid-cols-3 gap-3 p-4 sm:p-5">
                                    <div class="rounded-xl border border-white/5 bg-white/[0.04] p-3 sm:p-4">
                                        <p class="text-[10px] font-medium text-slate-400 sm:text-xs">MRR</p>
                                        <p class="mt-2 text-base font-semibold text-white sm:text-xl">12 480 €</p>
                                        <p class="mt-1 text-[10px] font-medium text-emerald-400 sm:text-xs">↗ Revenus récurrents</p>
                                    </div>
                                    <div class="rounded-xl border border-white/5 bg-white/[0.04] p-3 sm:p-4">
                                        <p class="text-[10px] font-medium text-slate-400 sm:text-xs">Abonnés actifs</p>
                                        <p class="mt-2 text-base font-semibold text-white sm:text-xl">248</p>
                                        <p class="mt-1 text-[10px] font-medium text-blue-300 sm:text-xs">Suivi en direct</p>
                                    </div>
                                    <div class="rounded-xl border border-white/5 bg-white/[0.04] p-3 sm:p-4">
                                        <p class="text-[10px] font-medium text-slate-400 sm:text-xs">Résiliation</p>
                                        <p class="mt-2 text-base font-semibold text-white sm:text-xl">2,4 %</p>
                                        <p class="mt-1 text-[10px] font-medium text-emerald-400 sm:text-xs">Tendance maîtrisée</p>
                                    </div>
                                </div>
                                <div class="mx-4 mb-4 rounded-xl border border-white/5 bg-white/[0.03] p-4 sm:mx-5 sm:mb-5 sm:p-5">
                                    <div class="flex items-start justify-between">
                                        <div>
                                            <p class="text-sm font-semibold text-white">Tendance du revenu</p>
                                            <p class="mt-1 text-xs text-slate-400">Aperçu illustratif · 6 derniers mois</p>
                                        </div>
                                        <span class="rounded-md bg-emerald-400/10 px-2 py-1 text-xs font-semibold text-emerald-300">+18,6 %</span>
                                    </div>
                                    <div class="relative mt-5 h-40">
                                        <div class="absolute inset-0 flex flex-col justify-between">
                                            <div class="border-t border-dashed border-white/10"></div>
                                            <div class="border-t border-dashed border-white/10"></div>
                                            <div class="border-t border-dashed border-white/10"></div>
                                            <div class="border-t border-dashed border-white/10"></div>
                                        </div>
                                        <svg class="absolute inset-0 h-full w-full overflow-visible" viewBox="0 0 600 160" preserveAspectRatio="none" role="img" aria-label="Aperçu illustratif de la progression des revenus">
                                            <defs>
                                                <linearGradient id="previewFill" x1="0" x2="0" y1="0" y2="1">
                                                    <stop offset="0%" stop-color="#3b82f6" stop-opacity=".32"/>
                                                    <stop offset="100%" stop-color="#3b82f6" stop-opacity="0"/>
                                                </linearGradient>
                                            </defs>
                                            <path d="M0 130 C45 125 55 112 100 116 S160 98 200 104 S260 86 300 92 S360 60 400 72 S460 51 500 60 S550 26 600 18 V160 H0Z" fill="url(#previewFill)"/>
                                            <path d="M0 130 C45 125 55 112 100 116 S160 98 200 104 S260 86 300 92 S360 60 400 72 S460 51 500 60 S550 26 600 18" fill="none" stroke="#60a5fa" stroke-width="3" vector-effect="non-scaling-stroke"/>
                                            <circle cx="600" cy="18" r="5" fill="#93c5fd" stroke="#0f172a" stroke-width="3"/>
                                        </svg>
                                    </div>
                                    <div class="mt-3 flex justify-between text-[10px] font-medium text-slate-500 sm:text-xs">
                                        <span>Jan</span><span>Fév</span><span>Mar</span><span>Avr</span><span>Mai</span><span>Juin</span>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between border-t border-white/10 px-5 py-3">
                                    <span class="text-xs text-slate-400">Plans les plus performants</span>
                                    <div class="flex items-center gap-2 text-[10px] text-slate-300 sm:text-xs"><span class="h-2 w-2 rounded-full bg-blue-400"></span>Pro <span class="ml-2 h-2 w-2 rounded-full bg-indigo-400"></span>Business</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section id="fonctionnalites" class="mx-auto max-w-7xl px-5 py-20 sm:px-8 sm:py-24">
                    <div class="mx-auto max-w-2xl text-center">
                        <p class="text-sm font-semibold uppercase tracking-[0.16em] text-blue-600">Tout au même endroit</p>
                        <h2 class="mt-3 text-3xl font-semibold tracking-tight text-slate-950 sm:text-4xl">Les bons chiffres. Les bonnes décisions.</h2>
                        <p class="mt-4 text-base leading-7 text-slate-600">Une vue claire de la santé de vos abonnements, sans jongler entre les feuilles de calcul.</p>
                    </div>

                    <div class="mt-12 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path d="M12 2v20m5-15H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" stroke-width="1.7" stroke-linecap="round"/></svg></span>
                            <h3 class="mt-5 text-base font-semibold text-slate-900">MRR & ARR</h3>
                            <p class="mt-2 text-sm leading-6 text-slate-600">Suivez le revenu récurrent mensuel et annuel à partir de vos abonnements actifs.</p>
                        </article>
                        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-violet-50 text-violet-600"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path d="M3 3v18h18M7 14l4-4 4 4 6-7" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                            <h3 class="mt-5 text-base font-semibold text-slate-900">Tendances lisibles</h3>
                            <p class="mt-2 text-sm leading-6 text-slate-600">Visualisez l’évolution des revenus, des inscriptions et des résiliations dans le temps.</p>
                        </article>
                        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m16 0v-2a4 4 0 0 0-3-3.9M14 3.1a4 4 0 0 1 0 7.8M12 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                            <h3 class="mt-5 text-base font-semibold text-slate-900">Clients & abonnements</h3>
                            <p class="mt-2 text-sm leading-6 text-slate-600">Retrouvez les clients, les offres associées et les statuts récents dans une seule vue.</p>
                        </article>
                        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path d="M4 5h16M7 12h10m-7 7h4" stroke-width="1.8" stroke-linecap="round"/></svg></span>
                            <h3 class="mt-5 text-base font-semibold text-slate-900">Filtres utiles</h3>
                            <p class="mt-2 text-sm leading-6 text-slate-600">Explorez vos indicateurs par offre et par période, sans perdre votre contexte.</p>
                        </article>
                        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-rose-50 text-rose-600"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path d="M12 3v12m0 0 5-5m-5 5-5-5M5 21h14" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                            <h3 class="mt-5 text-base font-semibold text-slate-900">Export prêt à partager</h3>
                            <p class="mt-2 text-sm leading-6 text-slate-600">Téléchargez les lignes filtrées en CSV et poursuivez vos analyses dans un tableur.</p>
                        </article>
                        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-slate-100 text-slate-700"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2" stroke-width="1.7"/><path d="M8 10V7a4 4 0 1 1 8 0v3m-4 5v2" stroke-width="1.7" stroke-linecap="round"/></svg></span>
                            <h3 class="mt-5 text-base font-semibold text-slate-900">Accès protégé</h3>
                            <p class="mt-2 text-sm leading-6 text-slate-600">Votre espace privé et votre API sont protégés par l’authentification Sublytic.</p>
                        </article>
                    </div>
                </section>

                <section id="comment-ca-marche" class="border-y border-slate-200 bg-slate-50">
                    <div class="mx-auto grid max-w-7xl gap-12 px-5 py-20 sm:px-8 lg:grid-cols-2 lg:items-center lg:py-24">
                        <div>
                            <p class="text-sm font-semibold uppercase tracking-[0.16em] text-blue-600">Simple dès le premier jour</p>
                            <h2 class="mt-3 text-3xl font-semibold tracking-tight text-slate-950 sm:text-4xl">De vos données aux décisions, sans détour.</h2>
                            <p class="mt-4 max-w-xl text-base leading-7 text-slate-600">Sublytic transforme les informations de vos abonnements en indicateurs faciles à suivre et à partager.</p>
                            <div class="mt-8 space-y-6">
                                <div class="flex gap-4">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-600 text-sm font-bold text-white">1</span>
                                    <div><h3 class="font-semibold text-slate-900">Centralisez vos abonnements</h3><p class="mt-1 text-sm leading-6 text-slate-600">Associez chaque client à son offre, son prix et son statut.</p></div>
                                </div>
                                <div class="flex gap-4">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-600 text-sm font-bold text-white">2</span>
                                    <div><h3 class="font-semibold text-slate-900">Lisez votre performance</h3><p class="mt-1 text-sm leading-6 text-slate-600">Suivez revenus récurrents, croissance et résiliations dans le temps.</p></div>
                                </div>
                                <div class="flex gap-4">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-600 text-sm font-bold text-white">3</span>
                                    <div><h3 class="font-semibold text-slate-900">Agissez avec confiance</h3><p class="mt-1 text-sm leading-6 text-slate-600">Filtrez votre activité et exportez les données pertinentes.</p></div>
                                </div>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xl shadow-slate-200/60 sm:p-7">
                            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                                <div><p class="text-sm font-semibold text-slate-900">Résumé de performance</p><p class="mt-1 text-xs text-slate-500">Aperçu de démonstration</p></div>
                                <span class="rounded-lg bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700">30 jours</span>
                            </div>
                            <div class="mt-5 grid grid-cols-2 gap-3">
                                <div class="rounded-xl bg-slate-50 p-4"><p class="text-xs text-slate-500">MRR</p><p class="mt-2 text-xl font-semibold text-slate-900">12 480 €</p><p class="mt-1 text-xs text-emerald-600">Revenu récurrent</p></div>
                                <div class="rounded-xl bg-slate-50 p-4"><p class="text-xs text-slate-500">Abonnements</p><p class="mt-2 text-xl font-semibold text-slate-900">248</p><p class="mt-1 text-xs text-blue-600">Actifs</p></div>
                            </div>
                            <div class="mt-5 rounded-xl border border-slate-100 p-4">
                                <div class="flex items-center justify-between"><p class="text-sm font-semibold text-slate-800">Revenu mensuel</p><span class="text-xs text-slate-500">Tendance illustrative</span></div>
                                <div class="mt-5 flex h-28 items-end gap-2">
                                    @foreach ([32, 45, 39, 58, 52, 72, 64, 86, 76, 100] as $height)
                                        <div class="flex-1 rounded-t-md bg-gradient-to-t from-blue-600 to-sky-400" style="height: {{ $height }}%"></div>
                                    @endforeach
                                </div>
                                <div class="mt-2 flex justify-between text-[10px] text-slate-400"><span>Début</span><span>Temps</span><span>Aujourd’hui</span></div>
                            </div>
                            <div class="mt-4 flex items-center justify-between rounded-xl bg-slate-950 px-4 py-3 text-white">
                                <div class="flex items-center gap-3"><span class="flex h-8 w-8 items-center justify-center rounded-lg bg-white/10 text-xs font-bold">P</span><div><p class="text-xs font-semibold">Plan le plus actif</p><p class="text-[10px] text-slate-400">Suivi par abonnements</p></div></div>
                                <span class="text-sm font-semibold">Pro <span class="text-blue-300">↗</span></span>
                            </div>
                        </div>
                    </div>
                </section>

                <section id="pourquoi-sublytic" class="mx-auto max-w-7xl px-5 py-20 text-center sm:px-8 sm:py-24">
                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50"><x-application-logo class="h-8 w-8"/></span>
                    <p class="mt-5 text-sm font-semibold uppercase tracking-[0.16em] text-blue-600">Fait pour voir plus clair</p>
                    <h2 class="mx-auto mt-3 max-w-2xl text-3xl font-semibold tracking-tight text-slate-950 sm:text-4xl">Moins de tableurs. Plus de visibilité.</h2>
                    <p class="mx-auto mt-4 max-w-2xl text-base leading-7 text-slate-600">Sublytic réunit les signaux essentiels de votre activité d’abonnement dans une expérience simple, rapide et cohérente.</p>
                    <div class="mt-8">
                        @auth
                            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-6 py-3.5 text-sm font-semibold text-white transition hover:bg-blue-500">Voir mon tableau de bord <span aria-hidden="true">→</span></a>
                        @else
                            <a href="{{ route('register') }}" class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-6 py-3.5 text-sm font-semibold text-white transition hover:bg-blue-500">Créer mon espace Sublytic <span aria-hidden="true">→</span></a>
                        @endauth
                    </div>
                </section>
            </main>

            <footer class="border-t border-slate-200 bg-white">
                <div class="mx-auto flex max-w-7xl flex-col gap-4 px-5 py-7 text-sm text-slate-500 sm:flex-row sm:items-center sm:justify-between sm:px-8">
                    <a href="{{ route('home') }}" class="flex items-center gap-2 font-semibold text-slate-800"><x-application-logo class="h-7 w-7"/>Sublytic</a>
                    <p>© {{ now()->year }} Sublytic. L’essentiel de vos revenus récurrents.</p>
                    <div class="flex items-center gap-4">
                        @guest
                            <a href="{{ route('login') }}" class="transition hover:text-blue-600">Connexion</a>
                            <a href="{{ route('register') }}" class="transition hover:text-blue-600">Inscription</a>
                        @else
                            <a href="{{ route('dashboard') }}" class="transition hover:text-blue-600">Tableau de bord</a>
                        @endguest
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
