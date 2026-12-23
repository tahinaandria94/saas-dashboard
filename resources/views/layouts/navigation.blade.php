<div>
    <div x-cloak x-show="sidebarOpen" class="fixed inset-0 z-40 bg-slate-950/60 lg:hidden" @click="sidebarOpen = false" aria-hidden="true"></div>

    <aside
        class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col bg-[#0b0e11] text-slate-300 transition-transform duration-200 lg:translate-x-0"
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        aria-label="Navigation principale"
    >
        <div class="flex h-16 items-center justify-between border-b border-white/10 px-6">
            <a href="{{ route('dashboard') }}" class="flex items-center rounded-lg bg-white px-2 py-1" @click="sidebarOpen = false" aria-label="Sublytic, tableau de bord">
                <x-application-logo class="h-11 w-auto" />
            </a>
            <button type="button" class="rounded-md p-2 text-slate-400 hover:bg-white/10 lg:hidden" @click="sidebarOpen = false" aria-label="Fermer le menu">
                <x-material-icon name="close" class="h-5 w-5" />
            </button>
        </div>

        <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-5">
            <a href="{{ route('dashboard') }}" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-400 transition hover:bg-white/5 hover:text-white">
                <x-material-icon name="home" class="h-5 w-5" />
                Accueil
            </a>
            <a href="{{ route('dashboard') }}#performance" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-lg bg-white/10 px-3 py-2.5 text-sm font-semibold text-white ring-1 ring-inset ring-white/10">
                <x-material-icon name="monitoring" class="h-5 w-5" />
                Performance
                <span class="ml-auto h-1.5 w-1.5 rounded-full bg-indigo-400"></span>
            </a>
            <a href="{{ route('dashboard') }}#insights" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-400 transition hover:bg-white/5 hover:text-white">
                <x-material-icon name="insights" class="h-5 w-5" />
                Insights
            </a>
            <span class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600" aria-disabled="true">
                <x-material-icon name="sync" class="h-5 w-5" />
                Automatisations
                <span class="ml-auto text-[10px] uppercase tracking-wide text-slate-600">Bientôt</span>
            </span>
            <span class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600" aria-disabled="true">
                <x-material-icon name="campaign" class="h-5 w-5" />
                Campagnes
                <span class="ml-auto text-[10px] uppercase tracking-wide text-slate-600">Bientôt</span>
            </span>

            <div class="!mt-6 border-t border-white/10 pt-5">
                <p class="px-3 pb-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-600">Gestion</p>
                <a href="{{ route('dashboard') }}#filters" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-400 transition hover:bg-white/5 hover:text-white">
                    <x-material-icon name="inventory_2" class="h-5 w-5" />
                    Produits
                </a>
                <a href="{{ route('dashboard') }}#latest-subscriptions" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-400 transition hover:bg-white/5 hover:text-white">
                    <x-material-icon name="group" class="h-5 w-5" />
                    Clients
                </a>
                <a href="{{ route('dashboard') }}#performance" @click="sidebarOpen = false" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-400 transition hover:bg-white/5 hover:text-white">
                    <x-material-icon name="bar_chart" class="h-5 w-5" />
                    Rapports
                </a>
                <a href="{{ route('subscriptions.export', request()->only(['plan_id', 'days'])) }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-400 transition hover:bg-white/5 hover:text-white">
                    <x-material-icon name="download" class="h-5 w-5" />
                    Outils
                    <span class="ml-auto text-[10px] text-slate-600">CSV</span>
                </a>
            </div>

            <div class="!mt-6 border-t border-white/10 pt-5">
                <p class="px-3 pb-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-600">Préférences</p>
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-400 transition hover:bg-white/5 hover:text-white">
                    <x-material-icon name="settings" class="h-5 w-5" />
                    Paramètres
                </a>
                <span class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600" aria-disabled="true">
                    <x-material-icon name="help" class="h-5 w-5" />
                    Assistance
                    <span class="ml-auto text-[10px] uppercase tracking-wide text-slate-600">Bientôt</span>
                </span>
            </div>
        </nav>

        <div class="border-t border-white/10 p-4">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-full bg-slate-700 text-sm font-semibold text-white">
                    @if (Auth::user()->profile_photo_path)
                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url(Auth::user()->profile_photo_path) }}" alt="" class="h-full w-full object-cover">
                    @else
                        {{ mb_substr(Auth::user()->name, 0, 1) }}
                    @endif
                </span>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-medium text-white">{{ Auth::user()->name }}</p>
                    <p class="truncate text-xs text-slate-500">{{ Auth::user()->email }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-lg p-2 text-slate-500 transition hover:bg-white/10 hover:text-white" aria-label="Se déconnecter">
                        <x-material-icon name="logout" class="h-5 w-5" />
                    </button>
                </form>
            </div>
        </div>
    </aside>
</div>
