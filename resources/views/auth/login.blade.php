<x-guest-layout>
    <div class="mb-8">
        <p class="text-sm font-semibold text-blue-600">Bon retour parmi nous</p>
        <h1 class="mt-2 text-3xl font-semibold tracking-tight text-slate-950">Connexion</h1>
        <p class="mt-2 text-sm leading-6 text-slate-500">Connectez-vous pour retrouver les indicateurs de votre activité.</p>
    </div>

    <x-auth-session-status class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" value="Adresse e-mail" class="mb-1.5 text-sm font-medium text-slate-700" />
            <x-text-input id="email" class="mt-0 block w-full rounded-xl border-slate-200 px-4 py-3 text-sm shadow-sm placeholder:text-slate-400 focus:border-blue-500 focus:ring-blue-500" type="email" name="email" :value="old('email')" placeholder="vous@exemple.com" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm" />
        </div>

        <div>
            <div class="mb-1.5 flex items-center justify-between">
                <x-input-label for="password" value="Mot de passe" class="text-sm font-medium text-slate-700" />
                @if (Route::has('password.request'))
                    <a class="text-xs font-semibold text-blue-600 transition hover:text-blue-700" href="{{ route('password.request') }}">Mot de passe oublié ?</a>
                @endif
            </div>
            <x-text-input id="password" class="mt-0 block w-full rounded-xl border-slate-200 px-4 py-3 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm" />
        </div>

        <label for="remember_me" class="flex items-center gap-2.5">
            <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-blue-600 shadow-sm focus:ring-blue-500" name="remember">
            <span class="text-sm text-slate-600">Garder ma session ouverte</span>
        </label>

        <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
            Se connecter <span aria-hidden="true">→</span>
        </button>
    </form>

    <p class="mt-8 text-center text-sm text-slate-500">
        Vous découvrez Sublytic ?
        <a href="{{ route('register') }}" class="font-semibold text-blue-600 transition hover:text-blue-700">Créer un compte</a>
    </p>
</x-guest-layout>
