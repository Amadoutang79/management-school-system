<x-guest-layout title="Connexion">
    <div>
        <p class="text-sm font-semibold uppercase tracking-[0.16em] text-indigo-600">Content de vous revoir</p>
        <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900">Connectez-vous</h2>
        <p class="mt-2 text-sm leading-6 text-slate-500">Accédez à votre espace de gestion scolaire.</p>
    </div>

    <x-auth-session-status class="mt-6" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
        @csrf

        <div>
            <label for="email" class="mb-1.5 block text-sm font-semibold text-slate-700">Adresse e-mail</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" inputmode="email" placeholder="nom@etablissement.com" aria-describedby="email-error" @if ($errors->has('email')) aria-invalid="true" @endif class="block w-full rounded-xl border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-indigo-500">
            <x-input-error id="email-error" :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div x-data="{ visible: false }">
            <div class="mb-1.5 flex items-center justify-between">
                <label for="password" class="block text-sm font-semibold text-slate-700">Mot de passe</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Mot de passe oublié ?</a>
                @endif
            </div>
            <div class="relative">
                <input id="password" name="password" x-bind:type="visible ? 'text' : 'password'" required autocomplete="current-password" placeholder="Votre mot de passe" aria-describedby="password-error" @if ($errors->has('password')) aria-invalid="true" @endif class="block w-full rounded-xl border-slate-300 bg-white px-4 py-3 pr-20 text-sm shadow-sm transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-indigo-500">
                <button type="button" @click="visible = !visible" x-text="visible ? 'Masquer' : 'Afficher'" :aria-label="visible ? 'Masquer le mot de passe' : 'Afficher le mot de passe'" class="absolute inset-y-0 right-3 my-auto h-fit text-xs font-semibold text-slate-500 hover:text-indigo-700"></button>
            </div>
            <x-input-error id="password-error" :messages="$errors->get('password')" class="mt-2" />
        </div>

        <label for="remember_me" class="inline-flex cursor-pointer items-center gap-2.5 text-sm text-slate-600">
            <input id="remember_me" type="checkbox" name="remember" value="1" @checked(old('remember')) class="rounded border-slate-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
            Se souvenir de moi
        </label>

        <button type="submit" class="group flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3.5 text-sm font-semibold text-white shadow-lg shadow-indigo-200 transition duration-200 hover:-translate-y-0.5 hover:bg-indigo-700 hover:shadow-indigo-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
            Se connecter
            <span aria-hidden="true" class="transition-transform group-hover:translate-x-1">→</span>
        </button>
    </form>

    <p class="mt-7 text-center text-sm text-slate-600">
        Vous n’avez pas encore de compte ?
        <a href="{{ route('register') }}" class="font-semibold text-indigo-600 hover:text-indigo-800">Créer un compte</a>
    </p>
</x-guest-layout>
