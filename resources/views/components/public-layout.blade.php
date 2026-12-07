@props(['title' => 'Blog'])
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Actualités et ressources de Management School System.">
    <title>{{ $title }} — Management School System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white font-sans text-slate-900 antialiased">
    <header x-data="{ open: false }" class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 sm:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-600 text-lg font-bold text-white">S</span>
                <span class="text-sm font-bold text-slate-900">Management School System</span>
            </a>
            <nav class="hidden items-center gap-6 md:flex" aria-label="Navigation principale">
                <a href="{{ route('home') }}#apropos" class="text-sm font-medium text-slate-600 hover:text-indigo-700">À propos</a>
                <a href="{{ route('home') }}#fonctionnalites" class="text-sm font-medium text-slate-600 hover:text-indigo-700">Fonctionnalités</a>
                <a href="{{ route('blog.index') }}" class="text-sm font-medium text-indigo-700">Blog</a>
                <a href="{{ route('home') }}#contact" class="text-sm font-medium text-slate-600 hover:text-indigo-700">Contact</a>
            </nav>
            <div class="hidden items-center gap-3 md:flex">
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Mon espace</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-700 hover:text-indigo-700">Connexion</a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Inscription</a>
                @endauth
            </div>
            <button type="button" @click="open = !open" :aria-expanded="open.toString()" aria-label="Ouvrir le menu" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 md:hidden">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h16" />
                    <path x-show="open" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m6 6 12 12M18 6 6 18" />
                </svg>
            </button>
        </div>
        <nav x-show="open" x-cloak class="border-t border-slate-100 px-5 py-3 md:hidden" aria-label="Navigation mobile">
            <div class="mx-auto grid max-w-7xl gap-1">
                <a href="{{ route('home') }}#apropos" class="rounded-lg px-3 py-2 text-sm text-slate-700">À propos</a>
                <a href="{{ route('home') }}#fonctionnalites" class="rounded-lg px-3 py-2 text-sm text-slate-700">Fonctionnalités</a>
                <a href="{{ route('blog.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-indigo-700">Blog</a>
                <a href="{{ route('home') }}#contact" class="rounded-lg px-3 py-2 text-sm text-slate-700">Contact</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="mt-2 rounded-lg bg-indigo-600 px-3 py-2.5 text-center text-sm font-semibold text-white">Mon espace</a>
                @else
                    <div class="mt-2 flex gap-3">
                        <a href="{{ route('login') }}" class="flex-1 rounded-lg border border-slate-200 px-3 py-2.5 text-center text-sm font-semibold text-slate-700">Connexion</a>
                        <a href="{{ route('register') }}" class="flex-1 rounded-lg bg-indigo-600 px-3 py-2.5 text-center text-sm font-semibold text-white">Inscription</a>
                    </div>
                @endauth
            </div>
        </nav>
    </header>

    {{ $slot }}

    <footer class="border-t border-slate-200 bg-slate-50">
        <div class="mx-auto flex max-w-7xl flex-col gap-3 px-5 py-6 text-sm text-slate-500 sm:flex-row sm:items-center sm:justify-between sm:px-8">
            <p>&copy; {{ date('Y') }} Management School System.</p>
            <a href="{{ route('home') }}" class="font-medium text-indigo-600 hover:text-indigo-800">Retour à l’accueil</a>
        </div>
    </footer>
</body>
</html>
