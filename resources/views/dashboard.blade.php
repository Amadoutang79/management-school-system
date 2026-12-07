<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Tableau de bord</h2>
                <p class="mt-1 text-sm text-gray-500">
                    <span id="greeting">Bienvenue</span> — voici un aperçu de votre établissement
                </p>
            </div>
            <div class="flex items-center gap-2 text-sm text-gray-500">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span id="today-date">…</span>
            </div>
        </div>
    </x-slot>

    {{-- CSS : animations pures, aucun JS requis --}}
    <style>
        @keyframes fadeSlideIn {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes slideInBanner {
            from { opacity: 0; transform: translateY(-20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes shimmer {
            0%   { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }

        .banner-in {
            animation: slideInBanner 0.7s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        .stat-card {
            opacity: 0;
            animation: fadeSlideIn 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1),
                        box-shadow 0.4s ease;
            will-change: transform;
        }
        .stat-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        .stat-card:hover .stat-icon {
            transform: scale(1.15) rotate(10deg);
        }
        .stat-card:hover .stat-arrow {
            transform: translateX(6px);
        }
        .stat-card:hover .stat-glow {
            opacity: 0.35;
        }
        .stat-icon {
            transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .stat-arrow {
            transition: transform 0.3s ease;
        }
        .stat-glow {
            transition: opacity 0.5s ease;
        }

        .progress-shimmer {
            background-image: linear-gradient(
                90deg,
                transparent,
                rgba(255,255,255,0.6),
                transparent
            );
            background-size: 200% 100%;
            animation: shimmer 2s infinite;
        }
    </style>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Bandeau de bienvenue animé --}}
            <div class="banner-in mb-8 overflow-hidden rounded-2xl bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 p-6 shadow-lg">
                <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
                    <div class="text-white">
                        <h3 class="text-xl font-bold sm:text-2xl">Bienvenue sur votre espace 👋</h3>
                        <p class="mt-1 text-sm text-indigo-100">
                            Gérez vos élèves, enseignants, classes et notes en un seul endroit.
                        </p>
                    </div>
                    <button type="button"
                            onclick="window.location.reload()"
                            class="group flex items-center gap-2 rounded-lg bg-white/20 px-4 py-2 text-sm font-medium text-white backdrop-blur transition hover:bg-white/30 active:scale-95">
                        <svg class="h-4 w-4 transition-transform duration-500 group-hover:rotate-180"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        <span>Actualiser</span>
                    </button>
                </div>
            </div>

            {{-- Grille des statistiques --}}
            @php
                $cards = [
                    ['label' => 'Élèves',                'count' => $studentsCount,        'route' => 'students.index',    'icon' => 'users',    'gradient' => 'from-blue-500 to-cyan-500',       'bg' => 'bg-blue-50',    'text' => 'text-blue-600'],
                    ['label' => 'Enseignants',           'count' => $teachersCount,        'route' => 'teachers.index',    'icon' => 'academic', 'gradient' => 'from-purple-500 to-pink-500',     'bg' => 'bg-purple-50',  'text' => 'text-purple-600'],
                    ['label' => 'Classes',               'count' => $classroomsCount,      'route' => 'classrooms.index',  'icon' => 'building', 'gradient' => 'from-emerald-500 to-teal-500',    'bg' => 'bg-emerald-50', 'text' => 'text-emerald-600'],
                    ['label' => 'Matières',              'count' => $subjectsCount,        'route' => 'subjects.index',    'icon' => 'book',     'gradient' => 'from-orange-500 to-amber-500',    'bg' => 'bg-orange-50',  'text' => 'text-orange-600'],
                    ['label' => 'Notes',                 'count' => $gradesCount,          'route' => 'grades.index',      'icon' => 'chart',    'gradient' => 'from-indigo-500 to-blue-600',     'bg' => 'bg-indigo-50',  'text' => 'text-indigo-600'],
                    ['label' => "Absences aujourd'hui",  'count' => $absencesTodayCount,   'route' => 'attendances.index', 'icon' => 'calendar', 'gradient' => 'from-rose-500 to-red-500',        'bg' => 'bg-rose-50',    'text' => 'text-rose-600'],
                ];
            @endphp

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($cards as $i => $card)
                    <a href="{{ route($card['route']) }}"
                       class="stat-card group relative overflow-hidden rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100"
                       style="animation-delay: {{ $i * 0.1 }}s;">

                        {{-- Barre colorée en haut --}}
                        <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r {{ $card['gradient'] }}"></div>

                        {{-- Halo coloré au survol --}}
                        <div class="stat-glow pointer-events-none absolute -right-8 -top-8 h-24 w-24 rounded-full bg-gradient-to-br {{ $card['gradient'] }} opacity-0 blur-2xl"></div>

                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-500">{{ $card['label'] }}</p>
                                <p class="counter mt-3 text-4xl font-extrabold tracking-tight text-gray-900"
                                   data-target="{{ $card['count'] }}">
                                    {{ $card['count'] }}
                                </p>
                            </div>

                            {{-- Icône --}}
                            <div class="stat-icon flex h-14 w-14 shrink-0 items-center justify-center rounded-xl {{ $card['bg'] }} {{ $card['text'] }}">
                                @switch($card['icon'])
                                    @case('users')
                                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        @break
                                    @case('academic')
                                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                                        </svg>
                                        @break
                                    @case('building')
                                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                        </svg>
                                        @break
                                    @case('book')
                                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                        </svg>
                                        @break
                                    @case('chart')
                                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                        </svg>
                                        @break
                                    @case('calendar')
                                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        @break
                                @endswitch
                            </div>
                        </div>

                        {{-- Barre de progression décorative --}}
                        <div class="mt-5 h-1.5 w-full overflow-hidden rounded-full bg-gray-100">
                            <div class="progress-shimmer h-full rounded-full bg-gradient-to-r {{ $card['gradient'] }}"
                                 style="width: {{ min(100, max(15, $card['count'] * 3)) }}%"></div>
                        </div>

                        {{-- Lien "Gérer" --}}
                        <div class="mt-4 flex items-center text-sm font-semibold {{ $card['text'] }}">
                            <span>Gérer {{ mb_strtolower($card['label']) }}</span>
                            <svg class="stat-arrow ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                            </svg>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    {{-- JavaScript natif, aucune dépendance --}}
    <script>
        (function () {
            function onReady(fn) {
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', fn);
                } else {
                    fn();
                }
            }

            onReady(function () {
                // 1. Salutation dynamique
                var greet = document.getElementById('greeting');
                if (greet) {
                    var h = new Date().getHours();
                    greet.textContent = h < 12 ? 'Bonjour' : (h < 18 ? 'Bon après-midi' : 'Bonsoir');
                }

                // 2. Date en français
                var dateEl = document.getElementById('today-date');
                if (dateEl) {
                    try {
                        dateEl.textContent = new Date().toLocaleDateString('fr-FR', {
                            weekday: 'long', year: 'numeric', month: 'long', day: 'numeric'
                        });
                    } catch (e) {
                        dateEl.textContent = new Date().toLocaleDateString();
                    }
                }

                // 3. Compteurs animés (count-up)
                var counters = document.querySelectorAll('[data-target]');
                counters.forEach(function (el) {
                    var target = parseInt(el.getAttribute('data-target'), 10) || 0;
                    if (target <= 0) return;

                    var duration = 1200;
                    var start = null;

                    function step(ts) {
                        if (!start) start = ts;
                        var progress = Math.min((ts - start) / duration, 1);
                        var eased = 1 - Math.pow(1 - progress, 3); // ease-out cubic
                        el.textContent = Math.round(eased * target).toLocaleString('fr-FR');
                        if (progress < 1) {
                            requestAnimationFrame(step);
                        }
                    }
                    requestAnimationFrame(step);
                });
            });
        })();
    </script>
</x-app-layout>