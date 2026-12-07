@props(['title' => 'Connexion'])
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#f8fafc">
        <title>{{ $title }} — Management School System</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">
        <main class="grid min-h-screen lg:grid-cols-2">
            <section class="relative flex min-h-screen flex-col px-5 py-6 sm:px-10 lg:px-14">
                <a href="{{ route('home') }}" class="inline-flex w-fit items-center gap-3" aria-label="Retour à l’accueil">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-600 text-lg font-bold text-white shadow-sm">S</span>
                    <span>
                        <span class="block text-sm font-bold tracking-tight text-slate-900">Management School</span>
                        <span class="block text-xs font-medium text-slate-500">School Management</span>
                    </span>
                </a>

                <div class="mx-auto flex w-full max-w-md flex-1 flex-col justify-center py-10">
                    <div class="auth-enter">
                        {{ $slot }}
                    </div>
                </div>

                <div class="flex items-center justify-between gap-4 text-xs text-slate-500">
                    <a href="{{ route('home') }}" class="hover:text-indigo-700">← Retour au site</a>
                    <span>© {{ date('Y') }} Management School System</span>
                </div>
            </section>

            <aside class="relative hidden min-h-screen overflow-hidden bg-slate-950 p-12 text-white lg:flex lg:flex-col lg:justify-between">
                <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-indigo-700/60 via-slate-950 to-slate-950"></div>
                <div class="absolute -right-20 top-28 h-72 w-72 rounded-full bg-indigo-500/20 blur-3xl auth-float"></div>
                <div class="absolute -bottom-28 -left-20 h-80 w-80 rounded-full bg-sky-400/10 blur-3xl auth-float auth-delay-2"></div>

                <div class="relative z-10 flex items-center gap-2 text-sm font-medium text-indigo-200">
                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                    Votre espace scolaire, simplement
                </div>

                <div class="relative z-10 mx-auto w-full max-w-xl">
                    <div class="auth-enter auth-delay-1">
                        <p class="text-sm font-semibold uppercase tracking-[0.18em] text-indigo-300">Management School System</p>
                        <h1 class="mt-5 text-4xl font-bold leading-tight tracking-tight xl:text-5xl">Toute l’école avance mieux quand tout est à sa place.</h1>
                        <p class="mt-5 max-w-lg text-base leading-7 text-slate-300">Retrouvez les dossiers des élèves, le suivi pédagogique, les services scolaires et les informations essentielles dans un espace organisé.</p>
                    </div>

                    <div class="mt-10 grid grid-cols-2 gap-3">
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4 backdrop-blur-sm auth-enter auth-delay-1">
                            <span class="text-lg text-indigo-300">01</span>
                            <p class="mt-2 text-sm font-semibold">Suivi des élèves</p>
                            <p class="mt-1 text-xs leading-5 text-slate-400">Dossiers, admissions et présences</p>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4 backdrop-blur-sm auth-enter auth-delay-2">
                            <span class="text-lg text-emerald-300">02</span>
                            <p class="mt-2 text-sm font-semibold">Gestion pédagogique</p>
                            <p class="mt-1 text-xs leading-5 text-slate-400">Notes, examens et bulletins</p>
                        </div>
                    </div>
                </div>

                <p class="relative z-10 text-xs text-slate-500">Un espace sécurisé, accessible aux utilisateurs autorisés.</p>
            </aside>
        </main>
    </body>
</html>
