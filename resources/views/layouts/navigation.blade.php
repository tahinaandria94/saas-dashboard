<div>
    <div x-cloak x-show="sidebarOpen" class="fixed inset-0 z-40 bg-slate-950/60 lg:hidden" @click="sidebarOpen = false" aria-hidden="true"></div>

    <aside
        class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col bg-[#0b0e11] text-slate-300 transition-transform duration-200 lg:translate-x-0"
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        aria-label="Navigation principale"
    >
        <div class="flex h-16 items-center justify-between border-b border-white/10 px-6">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 text-white" @click="sidebarOpen = false">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-500 text-base font-bold">S</span>
                <span class="text-lg font-semibold tracking-tight">saas<span class="text-indigo-400">.flow</span></span>
            </a>
            <button type="button" class="rounded-md p-2 text-slate-400 hover:bg-white/10 lg:hidden" @click="sidebarOpen = false" aria-label="Fermer le menu">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18" stroke-width="1.8" stroke-linecap="round"/></svg>
            </button>
        </div>

        <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-5">
            <a href="{{ route('dashboard') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-400 transition hover:bg-white/5 hover:text-white">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1V10Z" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Accueil
            </a>
            <a href="{{ route('dashboard') }}#performance" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-lg bg-white/10 px-3 py-2.5 text-sm font-semibold text-white ring-1 ring-inset ring-white/10">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="3" stroke-width="1.7"/><path d="M7 15v-4m5 4V7m5 8v-6" stroke-width="1.7" stroke-linecap="round"/></svg>
                Performance
                <span class="ml-auto h-1.5 w-1.5 rounded-full bg-indigo-400"></span>
            </a>
            <a href="{{ route('dashboard') }}#insights" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-400 transition hover:bg-white/5 hover:text-white">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path d="M9 18h6m-5 4h4m-5.8-7.5A7 7 0 1 1 15.8 15c-.8.6-1.3 1.4-1.3 2h-5c0-.6-.5-1.4-1.3-2Z" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Insights
            </a>
            <span class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600" aria-disabled="true">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path d="m13 2-3 8h7l-6 12 2-9H6l7-11Z" stroke-width="1.7" stroke-linejoin="round"/></svg>
                Automatisations
                <span class="ml-auto text-[10px] uppercase tracking-wide text-slate-600">Bientôt</span>
            </span>
            <span class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600" aria-disabled="true">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path d="m3 11 18-8-8 18-2-8-8-2Z" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Campagnes
                <span class="ml-auto text-[10px] uppercase tracking-wide text-slate-600">Bientôt</span>
            </span>

            <div class="!mt-6 border-t border-white/10 pt-5">
                <p class="px-3 pb-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-600">Gestion</p>
                <a href="{{ route('dashboard') }}#filters" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-400 transition hover:bg-white/5 hover:text-white">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z" stroke-width="1.7" stroke-linejoin="round"/><path d="m4.3 7.6 7.7 4.5 7.7-4.5M12 12v9" stroke-width="1.7" stroke-linejoin="round"/></svg>
                    Produits
                </a>
                <a href="{{ route('dashboard') }}#latest-subscriptions" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-400 transition hover:bg-white/5 hover:text-white">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m16 0v-2a4 4 0 0 0-3-3.9M14 3.1a4 4 0 0 1 0 7.8M12 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    Clients
                </a>
                <a href="{{ route('dashboard') }}#performance" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-400 transition hover:bg-white/5 hover:text-white">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path d="M4 19V5m0 14h16M8 15l4-4 3 3 5-7" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    Rapports
                </a>
                <a href="{{ route('subscriptions.export', request()->only(['plan_id', 'days'])) }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-400 transition hover:bg-white/5 hover:text-white">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path d="M12 3v12m0 0 5-5m-5 5-5-5M5 21h14" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    Outils
                    <span class="ml-auto text-[10px] text-slate-600">CSV</span>
                </a>
            </div>

            <div class="!mt-6 border-t border-white/10 pt-5">
                <p class="px-3 pb-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-600">Préférences</p>
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-400 transition hover:bg-white/5 hover:text-white">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><circle cx="12" cy="12" r="3" stroke-width="1.7"/><path d="m19.4 15 .1.1a1.7 1.7 0 1 1-2.4 2.4l-.1-.1a1.7 1.7 0 0 0-2.9 1.2v.2a1.7 1.7 0 1 1-3.4 0v-.2a1.7 1.7 0 0 0-2.9-1.2l-.1.1a1.7 1.7 0 1 1-2.4-2.4l.1-.1a1.7 1.7 0 0 0-1.2-2.9H4a1.7 1.7 0 1 1 0-3.4h.2a1.7 1.7 0 0 0 1.2-2.9l-.1-.1a1.7 1.7 0 1 1 2.4-2.4l.1.1a1.7 1.7 0 0 0 2.9-1.2V2a1.7 1.7 0 1 1 3.4 0v.2a1.7 1.7 0 0 0 2.9 1.2l.1-.1a1.7 1.7 0 1 1 2.4 2.4l-.1.1a1.7 1.7 0 0 0 1.2 2.9h.2a1.7 1.7 0 1 1 0 3.4h-.2a1.7 1.7 0 0 0-1.2 2.9Z" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    Paramètres
                </a>
                <span class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600" aria-disabled="true">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke-width="1.7"/><path d="M9.5 9a2.5 2.5 0 1 1 4.4 1.6c-1.2 1.1-1.9 1.4-1.9 3.4m0 3h.01" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    Assistance
                    <span class="ml-auto text-[10px] uppercase tracking-wide text-slate-600">Bientôt</span>
                </span>
            </div>
        </nav>

        <div class="border-t border-white/10 p-4">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-slate-700 text-sm font-semibold text-white">{{ mb_substr(Auth::user()->name, 0, 1) }}</span>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-medium text-white">{{ Auth::user()->name }}</p>
                    <p class="truncate text-xs text-slate-500">{{ Auth::user()->email }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-lg p-2 text-slate-500 transition hover:bg-white/10 hover:text-white" aria-label="Se déconnecter">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path d="M10 17l5-5-5-5m5 5H3m9-9h6a3 3 0 0 1 3 3v12a3 3 0 0 1-3 3h-6" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>
</div>
