@php($school = \App\Models\SchoolSetting::first())
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Management School System simplifie la gestion des élèves, des enseignants, des classes et des activités de votre établissement.">
    <title>Management School System — Gestion scolaire</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white font-sans text-slate-900 antialiased">
    <header x-data="{ open: false }" class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 sm:px-8">
            <a href="#accueil" class="flex items-center gap-3" aria-label="Management School System, accueil">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-600 text-lg font-bold text-white">S</span>
                <span>
                    <span class="block text-sm font-bold tracking-tight text-slate-900">Management School</span>
                    <span class="block text-xs font-medium text-slate-500">School Management</span>
                </span>
            </a>

            <button type="button" @click="open = !open" :aria-expanded="open.toString()" aria-label="Afficher le menu" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 md:hidden">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h16" />
                    <path x-show="open" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m6 6 12 12M18 6 6 18" />
                </svg>
            </button>

            <nav class="hidden items-center gap-7 md:flex" aria-label="Navigation principale">
                <a href="#accueil" class="text-sm font-medium text-slate-600 hover:text-indigo-700">Accueil</a>
                <a href="#apropos" class="text-sm font-medium text-slate-600 hover:text-indigo-700">À propos</a>
                <a href="#fonctionnalites" class="text-sm font-medium text-slate-600 hover:text-indigo-700">Fonctionnalités</a>
                <a href="#services" class="text-sm font-medium text-slate-600 hover:text-indigo-700">Nos services</a>
                <a href="#blog" class="text-sm font-medium text-slate-600 hover:text-indigo-700">Blog</a>
                <a href="#contact" class="text-sm font-medium text-slate-600 hover:text-indigo-700">Contact</a>
            </nav>

            <div class="hidden items-center gap-3 md:flex">
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">Mon espace</a>
                @else
                    <a href="{{ route('login') }}" class="px-3 py-2 text-sm font-semibold text-slate-700 hover:text-indigo-700">Connexion</a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">Inscription</a>
                @endauth
            </div>
        </div>

        <nav x-show="open" x-cloak x-transition class="border-t border-slate-100 bg-white px-5 py-4 md:hidden" aria-label="Navigation mobile">
            <div class="mx-auto grid max-w-7xl gap-1">
                <a @click="open = false" href="#accueil" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Accueil</a>
                <a @click="open = false" href="#apropos" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">À propos</a>
                <a @click="open = false" href="#fonctionnalites" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Fonctionnalités</a>
                <a @click="open = false" href="#services" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Nos services</a>
                <a @click="open = false" href="#blog" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Blog</a>
                <a @click="open = false" href="#contact" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Contact</a>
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

    <main>
        <section id="accueil" class="relative isolate overflow-hidden bg-slate-950">
            <div class="absolute inset-0 -z-10 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-indigo-700/50 via-slate-950 to-slate-950"></div>
            <div class="mx-auto grid max-w-7xl items-center gap-14 px-5 py-20 sm:px-8 sm:py-28 lg:grid-cols-[1.05fr_0.95fr] lg:py-32">
                <div>
                    <p class="inline-flex items-center gap-2 rounded-full border border-indigo-300/20 bg-indigo-300/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.18em] text-indigo-200">
                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                        La gestion scolaire, en toute simplicité
                    </p>
                    <h1 class="mt-7 max-w-2xl text-4xl font-bold leading-tight tracking-tight text-white sm:text-5xl lg:text-6xl">
                        BIENVENUE SUR NOTRE PLATEFORME
                        <span class="mt-4 block text-indigo-300">La gestion scolaire, simplement et efficacement.</span>
                    </h1>
                    <p class="mt-6 max-w-xl text-lg leading-8 text-slate-300">
                        Une plateforme moderne pour gérer les élèves, les enseignants, les classes, les notes et les activités de votre établissement.
                    </p>
                    <div class="mt-9 flex flex-wrap gap-4">
                        <a href="#fonctionnalites" class="rounded-lg bg-indigo-500 px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-indigo-950/30 transition hover:bg-indigo-400">Découvrir</a>
                        <a href="#contact" class="rounded-lg border border-white/20 px-6 py-3.5 text-sm font-semibold text-white transition hover:bg-white/10">Nous contacter</a>
                    </div>
                    <p class="mt-8 text-sm text-slate-400">
                        @auth
                            Déjà connecté ? <a href="{{ route('dashboard') }}" class="font-semibold text-indigo-300 hover:text-white">Accéder au tableau de bord</a>
                        @else
                            Déjà un compte ? <a href="{{ route('login') }}" class="font-semibold text-indigo-300 hover:text-white">Connexion</a>
                        @endauth
                    </p>
                </div>

                <div class="relative mx-auto w-full max-w-xl">
                    <div class="absolute -inset-5 rounded-[2rem] bg-indigo-500/20 blur-2xl"></div>
                    <div class="relative rounded-3xl border border-white/10 bg-white p-4 shadow-2xl shadow-black/30 sm:p-6">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600">Vue d’ensemble</p>
                                <p class="mt-1 text-lg font-bold text-slate-900">Votre établissement, organisé.</p>
                            </div>
                            <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">Espace sécurisé</span>
                        </div>
                        <div class="mt-5 grid grid-cols-2 gap-3">
                            <div class="rounded-2xl bg-indigo-50 p-4">
                                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-600 text-white" aria-hidden="true">É</span>
                                <p class="mt-4 text-sm font-semibold text-slate-900">Élèves</p>
                                <p class="mt-1 text-xs leading-5 text-slate-500">Dossiers, admissions et responsables</p>
                            </div>
                            <div class="rounded-2xl bg-emerald-50 p-4">
                                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-600 text-white" aria-hidden="true">N</span>
                                <p class="mt-4 text-sm font-semibold text-slate-900">Pédagogie</p>
                                <p class="mt-1 text-xs leading-5 text-slate-500">Notes, présences et bulletins</p>
                            </div>
                            <div class="rounded-2xl bg-amber-50 p-4">
                                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-500 text-white" aria-hidden="true">F</span>
                                <p class="mt-4 text-sm font-semibold text-slate-900">Finances</p>
                                <p class="mt-1 text-xs leading-5 text-slate-500">Frais, paiements et dépenses</p>
                            </div>
                            <div class="rounded-2xl bg-sky-50 p-4">
                                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-sky-600 text-white" aria-hidden="true">S</span>
                                <p class="mt-4 text-sm font-semibold text-slate-900">Services</p>
                                <p class="mt-1 text-xs leading-5 text-slate-500">Bibliothèque, transport et cantine</p>
                            </div>
                        </div>
                        <div class="mt-4 flex items-center gap-3 rounded-2xl bg-slate-50 p-4">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white text-indigo-600 shadow-sm" aria-hidden="true">✓</span>
                            <p class="text-sm leading-6 text-slate-600">Retrouvez les informations essentielles de l’école dans un espace centralisé.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="apropos" class="scroll-mt-24 py-20 sm:py-24">
            <div class="mx-auto grid max-w-7xl gap-10 px-5 sm:px-8 lg:grid-cols-2 lg:items-center">
                <div>
                    <p class="text-sm font-bold uppercase tracking-[0.16em] text-indigo-600">À propos</p>
                    <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Une école mieux organisée, au quotidien.</h2>
                    <p class="mt-5 leading-7 text-slate-600">Management School System rassemble les outils administratifs et pédagogiques dont un établissement a besoin pour suivre ses activités dans un même espace.</p>
                    <p class="mt-4 leading-7 text-slate-600">Notre mission : simplifier le travail des équipes, faciliter le suivi des élèves et rendre les informations scolaires plus accessibles aux personnes autorisées.</p>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <article class="rounded-2xl border border-slate-200 p-6">
                        <h3 class="font-semibold text-slate-900">Notre mission</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">Réduire la complexité administrative grâce à des outils clairs et centralisés.</p>
                    </article>
                    <article class="rounded-2xl border border-slate-200 p-6">
                        <h3 class="font-semibold text-slate-900">Notre vision</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">Accompagner les établissements vers une gestion scolaire plus fluide et mieux informée.</p>
                    </article>
                    <article class="rounded-2xl border border-slate-200 p-6 sm:col-span-2">
                        <h3 class="font-semibold text-slate-900">Nos valeurs</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">Simplicité, fiabilité, confidentialité et collaboration au service de la communauté scolaire.</p>
                    </article>
                </div>
            </div>
        </section>

        <section id="fonctionnalites" class="scroll-mt-24 bg-slate-50 py-20 sm:py-24">
            <div class="mx-auto max-w-7xl px-5 sm:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <p class="text-sm font-bold uppercase tracking-[0.16em] text-indigo-600">Fonctionnalités</p>
                    <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Les outils essentiels de votre établissement.</h2>
                    <p class="mt-4 leading-7 text-slate-600">Des dossiers élèves aux rapports, les principaux volets de la gestion scolaire sont réunis dans une seule plateforme.</p>
                </div>
                <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ([
                        ['Élèves et admissions', 'Suivez les dossiers, les inscriptions et les informations des familles.', 'bg-indigo-100 text-indigo-700', 'É'],
                        ['Enseignants et classes', 'Organisez les équipes pédagogiques, les classes et les matières.', 'bg-sky-100 text-sky-700', 'E'],
                        ['Notes et bulletins', 'Saisissez les évaluations, calculez les moyennes et préparez les bulletins.', 'bg-emerald-100 text-emerald-700', 'N'],
                        ['Présences et absences', 'Enregistrez les appels et consultez l’historique des présences.', 'bg-amber-100 text-amber-700', 'P'],
                        ['Emplois du temps', 'Planifiez les cours et repérez les conflits d’horaires.', 'bg-violet-100 text-violet-700', 'H'],
                        ['Frais et paiements', 'Suivez les frais scolaires, les règlements et les reçus.', 'bg-rose-100 text-rose-700', 'F'],
                        ['Bibliothèque et services', 'Gérez les prêts de livres, le transport et la cantine.', 'bg-cyan-100 text-cyan-700', 'B'],
                        ['Rapports et statistiques', 'Consultez les indicateurs d’effectifs, de présence et de finances.', 'bg-orange-100 text-orange-700', 'R'],
                    ] as [$title, $description, $color, $icon])
                        <article class="rounded-2xl border border-slate-200 bg-white p-6 transition hover:-translate-y-1 hover:shadow-lg hover:shadow-slate-200/60">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl {{ $color }} font-bold">{{ $icon }}</span>
                            <h3 class="mt-5 font-semibold text-slate-900">{{ $title }}</h3>
                            <p class="mt-2 text-sm leading-6 text-slate-600">{{ $description }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="services" class="scroll-mt-24 py-20 sm:py-24">
            <div class="mx-auto max-w-7xl px-5 sm:px-8">
                <div class="grid gap-10 lg:grid-cols-[0.8fr_1.2fr] lg:items-center">
                    <div>
                        <p class="text-sm font-bold uppercase tracking-[0.16em] text-indigo-600">Nos services</p>
                        <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Un accompagnement adapté à la vie scolaire.</h2>
                        <p class="mt-5 leading-7 text-slate-600">La plateforme aide les équipes à coordonner les opérations quotidiennes et à garder une vue d’ensemble sur les services de l’établissement.</p>
                        <a href="#contact" class="mt-7 inline-flex rounded-lg bg-indigo-600 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-700">Parler de votre établissement</a>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl bg-slate-50 p-6"><h3 class="font-semibold text-slate-900">Administration</h3><p class="mt-2 text-sm leading-6 text-slate-600">Élèves, familles, admissions, personnel et années scolaires.</p></div>
                        <div class="rounded-2xl bg-slate-50 p-6"><h3 class="font-semibold text-slate-900">Suivi pédagogique</h3><p class="mt-2 text-sm leading-6 text-slate-600">Notes, examens, présences, bulletins et emplois du temps.</p></div>
                        <div class="rounded-2xl bg-slate-50 p-6"><h3 class="font-semibold text-slate-900">Gestion financière</h3><p class="mt-2 text-sm leading-6 text-slate-600">Frais, encaissements, reçus et dépenses de l’établissement.</p></div>
                        <div class="rounded-2xl bg-slate-50 p-6"><h3 class="font-semibold text-slate-900">Services scolaires</h3><p class="mt-2 text-sm leading-6 text-slate-600">Bibliothèque, cantine, transport, équipements et communications.</p></div>
                    </div>
                </div>
            </div>
        </section>

        <section id="blog" class="scroll-mt-24 border-y border-slate-100 bg-white py-16 sm:py-20">
            <div class="mx-auto max-w-7xl px-5 sm:px-8">
                <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
                    <div>
                        <p class="text-sm font-bold uppercase tracking-[0.16em] text-indigo-600">Blog</p>
                        <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900">Conseils et actualités éducatives.</h2>
                    </div>
                    <p class="max-w-xl text-sm leading-6 text-slate-600">Les articles et actualités de l’établissement seront publiés ici. Revenez bientôt pour découvrir les prochaines publications.</p>
                </div>
                @if ($latestArticles->isNotEmpty())
                    <div class="mt-8 grid gap-5 md:grid-cols-3">
                        @foreach ($latestArticles as $article)
                            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white transition hover:-translate-y-1 hover:shadow-lg">
                                @if ($article->image_url)
                                    <img src="{{ $article->image_url }}" alt="" loading="lazy" class="h-40 w-full object-cover">
                                @else
                                    <div class="flex h-40 items-center justify-center bg-gradient-to-br from-indigo-100 via-slate-100 to-sky-100 text-3xl font-bold text-indigo-300" aria-hidden="true">{{ mb_substr($article->title, 0, 1) }}</div>
                                @endif
                                <div class="p-5">
                                    <div class="flex items-center justify-between gap-3 text-xs text-slate-500">
                                        <span class="font-semibold text-indigo-700">{{ $article->category }}</span>
                                        <time datetime="{{ $article->published_at->toIso8601String() }}">{{ $article->published_at->format('d/m/Y') }}</time>
                                    </div>
                                    <h3 class="mt-3 font-semibold text-slate-900"><a href="{{ route('blog.show', $article->slug) }}" class="hover:text-indigo-700">{{ $article->title }}</a></h3>
                                    <p class="mt-2 text-sm leading-6 text-slate-600">{{ $article->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($article->body), 100) }}</p>
                                </div>
                            </article>
                        @endforeach
                    </div>
                    <div class="mt-6 text-right"><a href="{{ route('blog.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">Tous les articles →</a></div>
                @else
                    <div class="mt-8 rounded-2xl border border-dashed border-slate-300 bg-slate-50 px-6 py-8 text-center">
                        <p class="font-medium text-slate-700">Aucun article publié pour le moment.</p>
                        <p class="mt-1 text-sm text-slate-500">Les prochaines actualités apparaîtront ici.</p>
                    </div>
                @endif
            </div>
        </section>

        <section id="faq" class="scroll-mt-24 py-20 sm:py-24">
            <div class="mx-auto max-w-3xl px-5 sm:px-8">
                <div class="text-center">
                    <p class="text-sm font-bold uppercase tracking-[0.16em] text-indigo-600">FAQ</p>
                    <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900">Questions fréquentes.</h2>
                </div>
                <div class="mt-10 divide-y divide-slate-200 border-y border-slate-200">
                    <details class="group py-5">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold text-slate-900">À qui s’adresse la plateforme ?<span class="text-indigo-600 transition group-open:rotate-45">+</span></summary>
                        <p class="mt-3 text-sm leading-6 text-slate-600">Elle est conçue pour les établissements qui souhaitent centraliser leurs activités administratives, pédagogiques et leurs services scolaires.</p>
                    </details>
                    <details class="group py-5">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold text-slate-900">Comment accéder aux données de l’école ?<span class="text-indigo-600 transition group-open:rotate-45">+</span></summary>
                        <p class="mt-3 text-sm leading-6 text-slate-600">Les données de gestion sont accessibles après connexion. Les droits disponibles dépendent du compte et de son rôle dans l’établissement.</p>
                    </details>
                    <details class="group py-5">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold text-slate-900">Comment obtenir des informations ou une présentation ?<span class="text-indigo-600 transition group-open:rotate-45">+</span></summary>
                        <p class="mt-3 text-sm leading-6 text-slate-600">Utilisez le formulaire de contact ci-dessous pour nous transmettre votre demande.</p>
                    </details>
                </div>
            </div>
        </section>

        <section id="contact" class="scroll-mt-24 bg-slate-950 py-20 sm:py-24">
            <div class="mx-auto grid max-w-7xl gap-12 px-5 sm:px-8 lg:grid-cols-[0.8fr_1.2fr]">
                <div class="text-white">
                    <p class="text-sm font-bold uppercase tracking-[0.16em] text-indigo-300">Contact</p>
                    <h2 class="mt-3 text-3xl font-bold tracking-tight sm:text-4xl">Parlons de votre projet scolaire.</h2>
                    <p class="mt-5 leading-7 text-slate-300">Une question ou besoin d’informations sur la plateforme ? Envoyez-nous un message et notre équipe vous répondra.</p>
                    <div class="mt-8 space-y-4 text-sm text-slate-300">
                        @if ($school?->email)
                            <p><span class="font-semibold text-white">Courriel :</span> <a class="hover:text-white" href="mailto:{{ $school->email }}">{{ $school->email }}</a></p>
                        @endif
                        @if ($school?->phone)
                            <p><span class="font-semibold text-white">Téléphone :</span> <a class="hover:text-white" href="tel:{{ $school->phone }}">{{ $school->phone }}</a></p>
                        @endif
                        @if ($school?->address)
                            <p><span class="font-semibold text-white">Adresse :</span> {{ $school->address }}</p>
                        @endif
                    </div>
                </div>
                <div class="rounded-2xl bg-white p-6 shadow-xl sm:p-8">
                    @if (session('contact_status'))
                        <div role="status" class="mb-5 rounded-lg bg-emerald-50 p-4 text-sm text-emerald-800">{{ session('contact_status') }}</div>
                    @endif
                    @if ($errors->any())
                        <div role="alert" class="mb-5 rounded-lg bg-red-50 p-4 text-sm text-red-700">{{ $errors->first() }}</div>
                    @endif
                    <form method="POST" action="{{ route('contact.store') }}" class="space-y-4">
                        @csrf
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="contact_name" class="mb-1.5 block text-sm font-medium text-slate-700">Nom et prénom</label>
                                <input id="contact_name" name="name" value="{{ old('name') }}" autocomplete="name" required class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="contact_email" class="mb-1.5 block text-sm font-medium text-slate-700">Adresse e-mail</label>
                                <input id="contact_email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                            </div>
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="contact_phone" class="mb-1.5 block text-sm font-medium text-slate-700">Téléphone (facultatif)</label>
                                <input id="contact_phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @error('phone')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="contact_subject" class="mb-1.5 block text-sm font-medium text-slate-700">Sujet</label>
                                <input id="contact_subject" name="subject" value="{{ old('subject') }}" required class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @error('subject')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                            </div>
                        </div>
                        <div>
                            <label for="contact_message" class="mb-1.5 block text-sm font-medium text-slate-700">Message</label>
                            <textarea id="contact_message" name="message" rows="5" required class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('message') }}</textarea>
                            @error('message')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <button type="submit" class="w-full rounded-lg bg-indigo-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700 sm:w-auto">Envoyer le message</button>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-slate-950 text-slate-400">
        <div class="mx-auto flex max-w-7xl flex-col gap-4 border-t border-white/10 px-5 py-7 text-sm sm:flex-row sm:items-center sm:justify-between sm:px-8">
            <p>&copy; {{ date('Y') }} Management School System. Tous droits réservés.</p>
            <div class="flex flex-wrap gap-5">
                <a href="#apropos" class="hover:text-white">À propos</a>
                <a href="#fonctionnalites" class="hover:text-white">Fonctionnalités</a>
                <a href="#contact" class="hover:text-white">Contact</a>
                @guest
                    <a href="{{ route('login') }}" class="hover:text-white">Connexion</a>
                    <a href="{{ route('register') }}" class="hover:text-white">Inscription</a>
                @endguest
            </div>
        </div>
    </footer>
</body>
</html>
