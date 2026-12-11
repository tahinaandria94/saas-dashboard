<x-guest-layout>
    <div class="mb-7">
        <p class="text-sm font-semibold text-blue-600">Votre espace commence ici</p>
        <h1 class="mt-2 text-3xl font-semibold tracking-tight text-slate-950">Créer votre compte</h1>
        <p class="mt-2 text-sm leading-6 text-slate-500">Quelques informations pour commencer à piloter vos abonnements avec Sublytic.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="name" value="Nom complet" class="mb-1.5 text-sm font-medium text-slate-700" />
            <x-text-input id="name" class="mt-0 block w-full rounded-xl border-slate-200 px-4 py-3 text-sm shadow-sm placeholder:text-slate-400 focus:border-blue-500 focus:ring-blue-500" type="text" name="name" :value="old('name')" placeholder="Votre nom" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2 text-sm" />
        </div>

        <div>
            <x-input-label for="email" value="Adresse e-mail professionnelle" class="mb-1.5 text-sm font-medium text-slate-700" />
            <x-text-input id="email" class="mt-0 block w-full rounded-xl border-slate-200 px-4 py-3 text-sm shadow-sm placeholder:text-slate-400 focus:border-blue-500 focus:ring-blue-500" type="email" name="email" :value="old('email')" placeholder="vous@entreprise.com" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm" />
        </div>

        <div>
            <x-input-label for="password" value="Mot de passe" class="mb-1.5 text-sm font-medium text-slate-700" />
            <x-text-input id="password" class="mt-0 block w-full rounded-xl border-slate-200 px-4 py-3 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500" type="password" name="password" required autocomplete="new-password" />
            <p class="mt-1.5 text-xs text-slate-400">Utilisez un mot de passe unique pour protéger votre compte.</p>
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm" />
        </div>

        <div>
            <x-input-label for="password_confirmation" value="Confirmer le mot de passe" class="mb-1.5 text-sm font-medium text-slate-700" />
            <x-text-input id="password_confirmation" class="mt-0 block w-full rounded-xl border-slate-200 px-4 py-3 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-sm" />
        </div>

        <p class="pt-1 text-xs leading-5 text-slate-500">
            En créant votre compte, vous acceptez d’utiliser Sublytic conformément aux règles de votre organisation.
        </p>

        <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
            Créer mon compte <span aria-hidden="true">→</span>
        </button>
    </form>

    <p class="mt-7 text-center text-sm text-slate-500">
        Vous avez déjà un compte ?
        <a href="{{ route('login') }}" class="font-semibold text-blue-600 transition hover:text-blue-700">Se connecter</a>
    </p>
</x-guest-layout>
