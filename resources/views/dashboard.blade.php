<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-400">Sublytic / Analyses</p>
                <h1 class="mt-1 text-xl font-semibold tracking-tight text-slate-900">Performance</h1>
            </div>
            <p class="text-sm text-slate-500">{{ now()->translatedFormat('d M Y') }}</p>
        </div>
    </x-slot>

    <div class="min-h-[calc(100vh-9rem)] bg-[#f7f8fa] lg:flex">
        <aside class="hidden w-52 shrink-0 border-r border-slate-200 bg-white px-4 py-6 lg:block" aria-label="Indicateurs de performance">
            <nav class="space-y-6">
                <div>
                    <p class="mb-2 px-2 text-xs font-semibold text-slate-900">Revenus</p>
                    <a href="{{ route('dashboard', array_merge(request()->only(['plan_id', 'days']), ['metric' => 'mrr'])) }}" class="block rounded-md px-2 py-2 text-sm {{ $metric === 'mrr' ? 'font-semibold text-indigo-600' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">MRR</a>
                    <a href="{{ route('dashboard', array_merge(request()->only(['plan_id', 'days']), ['metric' => 'arr'])) }}" class="block rounded-md px-2 py-2 text-sm {{ $metric === 'arr' ? 'font-semibold text-indigo-600' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">ARR</a>
                    <span class="block px-2 py-2 text-sm text-slate-400">Revenu net <span class="ml-1 text-[10px]">Bientôt</span></span>
                </div>

                <div>
                    <p class="mb-2 px-2 text-xs font-semibold text-slate-900">Abonnements</p>
                    <a href="{{ route('dashboard', array_merge(request()->only(['plan_id', 'days']), ['metric' => 'active'])) }}" class="block rounded-md px-2 py-2 text-sm {{ $metric === 'active' ? 'font-semibold text-indigo-600' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">Abonnements actifs</a>
                    <a href="{{ route('dashboard', array_merge(request()->only(['plan_id', 'days']), ['metric' => 'new'])) }}" class="block rounded-md px-2 py-2 text-sm {{ $metric === 'new' ? 'font-semibold text-indigo-600' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">Nouveaux abonnements</a>
                    <a href="{{ route('dashboard', array_merge(request()->only(['plan_id', 'days']), ['metric' => 'canceled'])) }}" class="block rounded-md px-2 py-2 text-sm {{ $metric === 'canceled' ? 'font-semibold text-indigo-600' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">Résiliations</a>
                </div>

                <div>
                    <p class="mb-2 px-2 text-xs font-semibold text-slate-900">Clients</p>
                    <a href="#latest-subscriptions" class="block rounded-md px-2 py-2 text-sm text-slate-500 hover:bg-slate-50 hover:text-slate-900">Abonnés</a>
                    <span class="block px-2 py-2 text-sm text-slate-400">ARPU · LTV <span class="ml-1 text-[10px]">Bientôt</span></span>
                </div>

                <div>
                    <p class="mb-2 px-2 text-xs font-semibold text-slate-900">Commerce</p>
                    <span class="block px-2 py-2 text-sm text-slate-400">Commandes · AOV <span class="ml-1 text-[10px]">Bientôt</span></span>
                </div>

                <div>
                    <p class="mb-2 px-2 text-xs font-semibold text-slate-900">Paiements</p>
                    <span class="block px-2 py-2 text-sm text-slate-400">Échecs de paiement <span class="ml-1 text-[10px]">Bientôt</span></span>
                </div>
            </nav>
        </aside>

        <div class="min-w-0 flex-1 px-4 py-6 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-[1500px] space-y-5">
                <section id="filters" class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
                    <div>
                        <h2 class="text-sm font-semibold text-slate-900">Vue de performance</h2>
                        <p class="mt-1 text-sm text-slate-500">Indicateurs SaaS et évolution des abonnements.</p>
                    </div>
                    <form method="GET" action="{{ route('dashboard') }}" class="flex flex-wrap items-end gap-2">
                        <input type="hidden" name="metric" value="{{ $metric }}">
                        <div>
                            <label for="plan_id" class="sr-only">Offre</label>
                            <select id="plan_id" name="plan_id" class="h-10 min-w-40 rounded-lg border-slate-200 bg-white text-sm text-slate-700 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Toutes les offres</option>
                                @foreach ($plans as $plan)
                                    <option value="{{ $plan->id }}" @selected($planId == $plan->id)>{{ $plan->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="days" class="sr-only">Période</label>
                            <select id="days" name="days" class="h-10 min-w-44 rounded-lg border-slate-200 bg-white text-sm text-slate-700 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Toute la période</option>
                                @foreach ([30 => '30 derniers jours', 90 => '90 derniers jours', 365 => '12 derniers mois'] as $value => $label)
                                    <option value="{{ $value }}" @selected($days == $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="inline-flex h-10 items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50">
                            <svg class="h-4 w-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path d="M4 5h16M7 12h10m-7 7h4" stroke-width="1.8" stroke-linecap="round"/></svg>
                            Filtrer
                        </button>
                        <a href="{{ route('subscriptions.export', ['plan_id' => $planId ?: null, 'days' => $days ?: null]) }}" class="inline-flex h-10 items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50">
                            <svg class="h-4 w-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path d="M12 3v12m0 0 5-5m-5 5-5-5M5 21h14" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            Exporter
                        </a>
                        @if ($planId || $days)
                            <a href="{{ route('dashboard', ['metric' => $metric]) }}" class="inline-flex h-10 items-center px-2 text-sm text-slate-500 hover:text-slate-900">Effacer</a>
                        @endif
                    </form>
                </section>

                <section id="insights" aria-label="Indicateurs clés" class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                    <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                        <p class="text-sm font-medium text-slate-500">Abonnements actifs</p>
                        <p class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">{{ number_format($activeCount, 0, ',', ' ') }}</p>
                    </article>
                    <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                        <p class="text-sm font-medium text-slate-500">Revenu mensuel récurrent</p>
                        <p class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">{{ number_format($mrr, 2, ',', ' ') }} <span class="text-base font-medium text-slate-500">€</span></p>
                    </article>
                    <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                        <p class="text-sm font-medium text-slate-500">Taux de résiliation</p>
                        <p class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">{{ number_format($churnRate, 1, ',', ' ') }} <span class="text-base font-medium text-slate-500">%</span></p>
                    </article>
                </section>

                <section id="performance" class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex flex-col gap-4 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">{{ $chartFormat === 'currency' ? 'Revenus' : 'Abonnements' }}</p>
                            <h2 class="mt-1 text-base font-semibold text-slate-900">{{ $chartTitle }}</h2>
                            <p class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">
                                @if ($chartFormat === 'currency')
                                    {{ number_format($chartValue, 2, ',', ' ') }} €
                                @else
                                    {{ number_format($chartValue, 0, ',', ' ') }}
                                @endif
                            </p>
                        </div>
                        <div class="flex items-center gap-2 self-start sm:self-center">
                            <span class="inline-flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-xs font-medium text-slate-600">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="2" stroke-width="1.7"/><path d="M16 2v4M8 2v4M3 10h18" stroke-width="1.7" stroke-linecap="round"/></svg>
                                {{ $days ? $days.' derniers jours' : 'Toute la période' }}
                            </span>
                        </div>
                    </div>

                    <div class="px-4 pb-5 pt-4 sm:px-6">
                        <div class="h-72 sm:h-80">
                            @if ($chartLabels->isNotEmpty())
                                <canvas id="performanceChart" role="img" aria-label="Graphique de {{ strtolower($chartTitle) }}"></canvas>
                            @else
                                <div class="flex h-full items-center justify-center rounded-lg bg-slate-50 text-sm text-slate-500">
                                    Aucune donnée ne correspond à cette période.
                                </div>
                            @endif
                        </div>
                    </div>

                    @if ($chartLabels->isNotEmpty())
                        <div class="overflow-x-auto border-t border-slate-100">
                            <table class="min-w-full text-left text-xs">
                                <thead class="bg-slate-50 text-[11px] font-medium text-slate-500">
                                    <tr>
                                        <th scope="col" class="sticky left-0 min-w-40 bg-slate-50 px-5 py-3 font-medium sm:px-6">Détail</th>
                                        @foreach ($chartLabels as $label)
                                            <th scope="col" class="min-w-24 px-4 py-3 font-medium">{{ \Illuminate\Support\Carbon::createFromFormat('Y-m', $label)->translatedFormat('M Y') }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-slate-700">
                                    <tr>
                                        <th scope="row" class="sticky left-0 bg-white px-5 py-3 font-medium text-slate-600 sm:px-6">Nouveaux</th>
                                        @foreach ($chartData as $value)
                                            <td class="px-4 py-3">{{ number_format($value, 0, ',', ' ') }}</td>
                                        @endforeach
                                    </tr>
                                    <tr>
                                        <th scope="row" class="sticky left-0 bg-white px-5 py-3 font-medium text-slate-600 sm:px-6">Résiliations</th>
                                        @foreach ($canceledChartData as $value)
                                            <td class="px-4 py-3 text-rose-600">{{ number_format($value, 0, ',', ' ') }}</td>
                                        @endforeach
                                    </tr>
                                    <tr>
                                        <th scope="row" class="sticky left-0 bg-white px-5 py-3 font-medium text-slate-600 sm:px-6">MRR</th>
                                        @foreach ($mrrChartData as $value)
                                            <td class="px-4 py-3 font-medium text-emerald-700">{{ number_format($value, 2, ',', ' ') }} €</td>
                                        @endforeach
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    @endif
                </section>

                <section id="latest-subscriptions" class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex items-center justify-between px-5 py-5 sm:px-6">
                        <div>
                            <h2 class="text-base font-semibold text-slate-900">Derniers abonnements</h2>
                            <p class="mt-1 text-sm text-slate-500">Activité récente des clients et des offres.</p>
                        </div>
                        <span class="text-sm text-slate-500">{{ $latest->count() }} résultat{{ $latest->count() > 1 ? 's' : '' }}</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                            <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                                <tr>
                                    <th scope="col" class="px-5 py-3.5 sm:px-6">Client</th>
                                    <th scope="col" class="px-5 py-3.5">Offre</th>
                                    <th scope="col" class="px-5 py-3.5">Statut</th>
                                    <th scope="col" class="px-5 py-3.5 sm:px-6">Date de début</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse ($latest as $subscription)
                                    <tr class="transition hover:bg-slate-50/80">
                                        <td class="whitespace-nowrap px-5 py-4 sm:px-6">
                                            <p class="font-medium text-slate-900">{{ $subscription->customer->name }}</p>
                                            <p class="mt-0.5 text-xs text-slate-500">{{ $subscription->customer->email }}</p>
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-4 text-slate-700">{{ $subscription->plan->name }}</td>
                                        <td class="whitespace-nowrap px-5 py-4">
                                            @if ($subscription->status === 'active')
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>Actif</span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600"><span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>Résilié</span>
                                            @endif
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-4 text-slate-600 sm:px-6">{{ $subscription->started_at->format('d/m/Y') }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="px-6 py-12 text-center text-sm text-slate-500">Aucun abonnement trouvé pour ces filtres.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
        </div>
    </div>

    @if ($chartLabels->isNotEmpty())
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const canvas = document.getElementById('performanceChart');

                if (!canvas || !window.Chart) {
                    return;
                }

                const labels = @json($chartLabels);
                const context = canvas.getContext('2d');
                const gradient = context.createLinearGradient(0, 0, 0, canvas.clientHeight);
                gradient.addColorStop(0, 'rgba(37, 99, 235, 0.18)');
                gradient.addColorStop(1, 'rgba(37, 99, 235, 0)');
                const isCurrency = @json($chartFormat === 'currency');
                const formatter = new Intl.NumberFormat('fr-FR', isCurrency
                    ? { style: 'currency', currency: 'EUR', maximumFractionDigits: 0 }
                    : { maximumFractionDigits: 0 });

                new window.Chart(canvas, {
                    type: 'line',
                    data: {
                        labels,
                        datasets: [{
                            label: @json($chartTitle),
                            data: @json($chartData),
                            borderColor: '#2878c7',
                            backgroundColor: gradient,
                            borderWidth: 2.5,
                            fill: true,
                            tension: 0.34,
                            cubicInterpolationMode: 'monotone',
                            pointRadius: 0,
                            pointHoverRadius: 5,
                            pointHoverBackgroundColor: '#2878c7',
                            pointHoverBorderColor: '#ffffff',
                            pointHoverBorderWidth: 2,
                        }],
                    },
                    options: {
                        maintainAspectRatio: false,
                        interaction: { mode: 'index', intersect: false },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#1e293b',
                                titleColor: '#cbd5e1',
                                bodyColor: '#ffffff',
                                padding: 12,
                                displayColors: false,
                                callbacks: {
                                    title: (items) => {
                                        const date = new Date(`${items[0].label}-01T00:00:00`);
                                        return new Intl.DateTimeFormat('fr-FR', { month: 'long', year: 'numeric' }).format(date);
                                    },
                                    label: (item) => formatter.format(item.parsed.y),
                                },
                            },
                        },
                        scales: {
                            x: {
                                grid: { display: false },
                                border: { display: false },
                                ticks: {
                                    color: '#64748b',
                                    maxRotation: 0,
                                    autoSkip: true,
                                    callback: (value) => {
                                        const date = new Date(`${labels[value]}-01T00:00:00`);
                                        return new Intl.DateTimeFormat('fr-FR', { month: 'short', year: '2-digit' }).format(date);
                                    },
                                },
                            },
                            y: {
                                beginAtZero: !isCurrency,
                                border: { display: false },
                                grid: { color: '#edf0f4' },
                                ticks: {
                                    color: '#64748b',
                                    maxTicksLimit: 5,
                                    callback: (value) => formatter.format(value),
                                },
                            },
                        },
                    },
                });
            });
        </script>
    @endif
</x-app-layout>
