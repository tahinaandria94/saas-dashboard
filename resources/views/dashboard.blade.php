<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-medium text-indigo-600">Espace de pilotage</p>
                <h1 class="mt-1 text-2xl font-semibold tracking-tight text-slate-900">Vue d’ensemble</h1>
            </div>
            <p class="text-sm text-slate-500">{{ now()->format('d/m/Y') }}</p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl space-y-8">
            <section class="overflow-hidden rounded-2xl bg-gradient-to-br from-slate-950 via-indigo-950 to-indigo-800 px-6 py-8 text-white shadow-xl shadow-indigo-950/10 sm:px-8 sm:py-10">
                <div class="max-w-2xl">
                    <p class="text-sm font-semibold uppercase tracking-[0.18em] text-indigo-200">SaaS Dashboard</p>
                    <h2 class="mt-3 text-2xl font-semibold tracking-tight sm:text-3xl">Gardez le contrôle de vos revenus récurrents.</h2>
                    <p class="mt-3 max-w-xl text-sm leading-6 text-indigo-100/80 sm:text-base">
                        Suivez vos abonnements, vos clients et les indicateurs clés de votre activité depuis un seul endroit.
                    </p>
                </div>
            </section>

            <section aria-label="Indicateurs clés" class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Abonnements actifs</p>
                            <p class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">{{ number_format($activeCount, 0, ',', ' ') }}</p>
                            <p class="mt-2 text-sm text-slate-500">Clients actuellement abonnés</p>
                        </div>
                        <span class="rounded-xl bg-emerald-50 p-3 text-emerald-600">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m16 0v-2a4 4 0 0 0-3-3.87M14 3.13a4 4 0 0 1 0 7.75M14 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </div>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Revenu mensuel récurrent</p>
                            <p class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">{{ number_format($mrr, 2, ',', ' ') }} <span class="text-xl font-medium text-slate-500">€</span></p>
                            <p class="mt-2 text-sm text-slate-500">Calculé sur les abonnements actifs</p>
                        </div>
                        <span class="rounded-xl bg-indigo-50 p-3 text-indigo-600">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path d="M12 2v20m5-15H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </div>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:col-span-2 xl:col-span-1">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Taux de résiliation</p>
                            <p class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">{{ number_format($churnRate, 1, ',', ' ') }} <span class="text-xl font-medium text-slate-500">%</span></p>
                            <p class="mt-2 text-sm text-slate-500">Part des abonnements résiliés</p>
                        </div>
                        <span class="rounded-xl bg-amber-50 p-3 text-amber-600">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path d="M3 3v18h18M7 14l4-4 4 4 6-7" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </div>
                </article>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="mb-5">
                    <h2 class="text-base font-semibold text-slate-900">Filtrer les données</h2>
                    <p class="mt-1 text-sm text-slate-500">Affinez les indicateurs et les abonnements affichés.</p>
                </div>
                <form method="GET" action="{{ route('dashboard') }}" class="flex flex-col gap-4 sm:flex-row sm:items-end">
                    <div class="w-full sm:max-w-xs">
                        <label for="plan_id" class="mb-1.5 block text-sm font-medium text-slate-700">Offre</label>
                        <select id="plan_id" name="plan_id" class="block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Toutes les offres</option>
                            @foreach ($plans as $plan)
                                <option value="{{ $plan->id }}" @selected($planId == $plan->id)>{{ $plan->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="w-full sm:max-w-xs">
                        <label for="days" class="mb-1.5 block text-sm font-medium text-slate-700">Période</label>
                        <select id="days" name="days" class="block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Toute la période</option>
                            @foreach ([30 => '30 derniers jours', 90 => '90 derniers jours', 365 => '12 derniers mois'] as $value => $label)
                                <option value="{{ $value }}" @selected($days == $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                            Appliquer les filtres
                        </button>
                        <a href="{{ route('dashboard') }}" class="rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900">
                            Réinitialiser
                        </a>
                        <a href="{{ route('subscriptions.export', ['plan_id' => $planId ?: null, 'days' => $days ?: null]) }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-700">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path d="M12 3v12m0 0 5-5m-5 5-5-5M5 21h14" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            Exporter en CSV
                        </a>
                    </div>
                </form>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <h2 class="text-base font-semibold text-slate-900">Nouveaux abonnements</h2>
                        <p class="mt-1 text-sm text-slate-500">Évolution mensuelle selon les filtres sélectionnés.</p>
                    </div>
                </div>
                <div class="mt-6 h-72">
                    @if ($chartLabels->isNotEmpty())
                        <canvas id="subscriptionsChart" role="img" aria-label="Graphique des nouveaux abonnements par mois"></canvas>
                    @else
                        <div class="flex h-full items-center justify-center rounded-xl bg-slate-50 text-sm text-slate-500">
                            Aucun abonnement ne correspond à cette période.
                        </div>
                    @endif
                </div>
            </section>

            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-col gap-1 px-5 py-5 sm:flex-row sm:items-end sm:justify-between sm:px-6">
                    <div>
                        <h2 class="text-base font-semibold text-slate-900">Derniers abonnements</h2>
                        <p class="mt-1 text-sm text-slate-500">Les dix abonnements les plus récents.</p>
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
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse ($latest as $subscription)
                                <tr class="transition hover:bg-slate-50/80">
                                    <td class="whitespace-nowrap px-5 py-4 sm:px-6">
                                        <p class="font-medium text-slate-900">{{ $subscription->customer->name }}</p>
                                        <p class="mt-0.5 text-xs text-slate-500">{{ $subscription->customer->email }}</p>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-700">{{ $subscription->plan->name }}</td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        @if ($subscription->status === 'active')
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700">
                                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>Actif
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600">
                                                <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>Résilié
                                            </span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600 sm:px-6">{{ $subscription->started_at->format('d/m/Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center">
                                        <p class="font-medium text-slate-800">Aucun abonnement trouvé</p>
                                        <p class="mt-1 text-sm text-slate-500">Essayez de modifier ou de réinitialiser les filtres.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>

    @if ($chartLabels->isNotEmpty())
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const canvas = document.getElementById('subscriptionsChart');

                if (!canvas || !window.Chart) {
                    return;
                }

                new window.Chart(canvas, {
                    type: 'bar',
                    data: {
                        labels: @json($chartLabels),
                        datasets: [{
                            label: 'Nouveaux abonnements',
                            data: @json($chartData),
                            backgroundColor: '#6366f1',
                            borderRadius: 6,
                            maxBarThickness: 36,
                        }],
                    },
                    options: {
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                        },
                        scales: {
                            x: {
                                grid: { display: false },
                                ticks: { color: '#64748b' },
                            },
                            y: {
                                beginAtZero: true,
                                ticks: { precision: 0, color: '#64748b' },
                                grid: { color: '#e2e8f0' },
                            },
                        },
                    },
                });
            });
        </script>
    @endif
</x-app-layout>
