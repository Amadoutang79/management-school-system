<x-guest-layout title="Inscription">
    <div>
        <p class="text-sm font-semibold uppercase tracking-[0.16em] text-indigo-600">Rejoignez la plateforme</p>
        <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900">Créez votre compte</h2>
        <p class="mt-2 text-sm leading-6 text-slate-500">Renseignez vos informations pour accéder à votre espace scolaire.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="mt-7 space-y-4">
        @csrf

        <div>
            <label for="name" class="mb-1.5 block text-sm font-semibold text-slate-700">Nom complet</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Ex. Awa Diallo" aria-describedby="name-error" @if ($errors->has('name')) aria-invalid="true" @endif class="block w-full rounded-xl border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-indigo-500">
            <x-input-error id="name-error" :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <label for="email" class="mb-1.5 block text-sm font-semibold text-slate-700">Adresse e-mail</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username" inputmode="email" placeholder="nom@etablissement.com" aria-describedby="email-error" @if ($errors->has('email')) aria-invalid="true" @endif class="block w-full rounded-xl border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-indigo-500">
            <x-input-error id="email-error" :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div x-data="{ visible: false }">
            <label for="password" class="mb-1.5 block text-sm font-semibold text-slate-700">Mot de passe</label>
            <div class="relative">
                <input id="password" name="password" x-bind:type="visible ? 'text' : 'password'" required autocomplete="new-password" placeholder="Au moins 8 caractères" aria-describedby="password-hint password-error" @if ($errors->has('password')) aria-invalid="true" @endif class="block w-full rounded-xl border-slate-300 bg-white px-4 py-3 pr-20 text-sm shadow-sm transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-indigo-500">
                <button type="button" @click="visible = !visible" x-text="visible ? 'Masquer' : 'Afficher'" :aria-label="visible ? 'Masquer le mot de passe' : 'Afficher le mot de passe'" class="absolute inset-y-0 right-3 my-auto h-fit text-xs font-semibold text-slate-500 hover:text-indigo-700"></button>
            </div>
            <p id="password-hint" class="mt-1.5 text-xs text-slate-500">Choisissez un mot de passe sûr.</p>
            <x-input-error id="password-error" :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <label for="password_confirmation" class="mb-1.5 block text-sm font-semibold text-slate-700">Confirmer le mot de passe</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" placeholder="Saisissez à nouveau le mot de passe" aria-describedby="password-confirmation-error" @if ($errors->has('password_confirmation')) aria-invalid="true" @endif class="block w-full rounded-xl border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-indigo-500">
            <x-input-error id="password-confirmation-error" :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <p class="rounded-xl bg-indigo-50 px-4 py-3 text-xs leading-5 text-indigo-800">La création du compte donne accès aux fonctionnalités prévues pour votre rôle. Les permissions complémentaires sont gérées par l’établissement.</p>

        <button type="submit" class="group flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3.5 text-sm font-semibold text-white shadow-lg shadow-indigo-200 transition duration-200 hover:-translate-y-0.5 hover:bg-indigo-700 hover:shadow-indigo-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
            Créer mon compte
            <span aria-hidden="true" class="transition-transform group-hover:translate-x-1">→</span>
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-600">
        Vous avez déjà un compte ?
        <a href="{{ route('login') }}" class="font-semibold text-indigo-600 hover:text-indigo-800">Se connecter</a>
    </p>
</x-guest-layout>
