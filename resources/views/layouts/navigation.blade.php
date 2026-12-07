@php
    $menuGroups = [
        [
            'title' => 'Général',
            'items' => [
                ['label' => 'Tableau de bord', 'route' => 'dashboard', 'active' => 'dashboard'],
            ],
        ],
        [
            'title' => 'Administration scolaire',
            'items' => [
                ['label' => 'Élèves', 'route' => 'students.index', 'active' => 'students.*', 'permission' => 'manage-students'],
                ['label' => 'Admissions', 'route' => 'admissions.index', 'active' => 'admissions.*', 'permission' => 'manage-admissions'],
                ['label' => 'Parents et tuteurs', 'route' => 'parents.index', 'active' => 'parents.*', 'permission' => 'manage-parents'],
                ['label' => 'Enseignants', 'route' => 'teachers.index', 'active' => 'teachers.*', 'permission' => 'manage-teachers'],
                ['label' => 'Classes et niveaux', 'route' => 'classrooms.index', 'active' => 'classrooms.*', 'permission' => 'manage-classrooms'],
                ['label' => 'Matières', 'route' => 'subjects.index', 'active' => 'subjects.*', 'permission' => 'manage-subjects'],
                ['label' => 'Programmes scolaires', 'route' => 'curriculum.index', 'active' => 'curriculum.*', 'permission' => 'manage-curriculum'],
                ['label' => 'Années scolaires', 'route' => 'school-years.index', 'active' => 'school-years.*', 'permission' => 'manage-school-years'],
            ],
        ],
        [
            'title' => 'Pédagogie',
            'items' => [
                ['label' => 'Notes et évaluations', 'route' => 'grades.index', 'active' => 'grades.*', 'permission' => 'manage-grades'],
                ['label' => 'Bulletins scolaires', 'route' => 'reports.gradebook', 'active' => 'reports.gradebook', 'permission' => 'manage-grade-reports'],
                ['label' => 'Présences et absences', 'route' => 'attendances.index', 'active' => 'attendances.*', 'permission' => 'manage-attendances'],
                ['label' => 'Emplois du temps', 'route' => 'timetables.index', 'active' => 'timetables.*', 'permission' => 'manage-timetables'],
                ['label' => 'Examens', 'route' => 'exams.index', 'active' => 'exams.*', 'permission' => 'manage-exams'],
            ],
        ],
        [
            'title' => 'Services scolaires',
            'items' => [
                ['label' => 'Frais et paiements', 'route' => 'finance.index', 'active' => 'finance.*', 'permission' => 'manage-finance'],
                ['label' => 'Dépenses et comptabilité', 'route' => 'expenses.index', 'active' => 'expenses.*', 'permission' => 'manage-expenses'],
                ['label' => 'Bibliothèque', 'route' => 'library.index', 'active' => 'library.*', 'permission' => 'manage-library'],
                ['label' => 'Transport scolaire', 'route' => 'transport.index', 'active' => 'transport.*', 'permission' => 'manage-transport'],
                ['label' => 'Cantine', 'route' => 'canteen.index', 'active' => 'canteen.*', 'permission' => 'manage-canteen'],
                ['label' => 'Personnel', 'route' => 'staff.index', 'active' => 'staff.*', 'permission' => 'manage-staff'],
                ['label' => 'Paie du personnel', 'route' => 'payroll.index', 'active' => 'payroll.*', 'permission' => 'manage-payroll'],
                ['label' => 'Congés du personnel', 'route' => 'staff-leaves.index', 'active' => 'staff-leaves.*', 'permission' => 'manage-staff-leaves'],
                ['label' => 'Équipements', 'route' => 'equipment.index', 'active' => 'equipment.*', 'permission' => 'manage-equipment'],
                ['label' => 'Communications', 'route' => 'announcements.index', 'active' => 'announcements.*', 'permission' => 'manage-announcements'],
            ],
        ],
        [
            'title' => 'Pilotage',
            'items' => [
                ['label' => 'Rapports et statistiques', 'route' => 'reports.index', 'active' => 'reports.index', 'permission' => 'manage-reports'],
                ['label' => 'Utilisateurs et permissions', 'route' => 'users.index', 'active' => 'users.*', 'permission' => 'manage-users'],
                ['label' => 'Gestion du blog', 'route' => 'admin.blog.index', 'active' => 'admin.blog.*', 'permission' => 'manage-blog'],
                ['label' => 'Paramètres', 'route' => 'settings.edit', 'active' => 'settings.*', 'permission' => 'manage-settings'],
            ],
        ],
    ];
@endphp

<nav x-data="{ open: false }" class="border-b border-gray-200 bg-white lg:sticky lg:top-0 lg:flex lg:h-screen lg:w-72 lg:shrink-0 lg:flex-col lg:border-b-0 lg:border-r">
    <div class="flex h-16 items-center justify-between border-b border-gray-100 px-4">
        <a href="{{ route('dashboard') }}" class="flex min-w-0 items-center gap-3">
            <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
            <span class="truncate text-sm font-semibold text-gray-800">Management School System</span>
        </a>
        <button
            type="button"
            @click="open = !open"
            class="inline-flex items-center justify-center rounded-md p-2 text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-indigo-500 lg:hidden"
            :aria-expanded="open.toString()"
            aria-label="Ouvrir ou fermer le menu"
        >
            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                <path :class="{'hidden': open, 'inline-flex': !open}" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                <path :class="{'hidden': !open, 'inline-flex': open}" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <div :class="{'block': open, 'hidden': !open}" class="hidden min-h-0 flex-1 overflow-y-auto px-3 py-4 lg:block">
        @foreach ($menuGroups as $group)
            @php($visibleItems = array_filter($group['items'], fn ($item) => ! isset($item['permission']) || Auth::user()->can($item['permission'])))
            @if (count($visibleItems))
            <div class="mb-5">
                <h2 class="px-3 pb-2 text-xs font-semibold uppercase tracking-wider text-gray-400">{{ $group['title'] }}</h2>
                <div class="space-y-1">
                    @foreach ($visibleItems as $item)
                        @if (isset($item['route']))
                            <a
                                href="{{ route($item['route']) }}"
                                @if (request()->routeIs($item['active'])) aria-current="page" @endif
                                @click="open = false"
                                class="flex items-center rounded-md px-3 py-2 text-sm font-medium transition {{ request()->routeIs($item['active']) ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900' }}"
                            >
                                {{ $item['label'] }}
                            </a>
                        @else
                            <div
                                aria-disabled="true"
                                title="Module à développer"
                                class="flex items-center justify-between rounded-md px-3 py-2 text-sm text-gray-400"
                            >
                                <span>{{ $item['label'] }}</span>
                                <span class="ml-2 shrink-0 rounded bg-gray-100 px-1.5 py-0.5 text-[10px] font-medium uppercase tracking-wide text-gray-500">À venir</span>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
            @endif
        @endforeach
    </div>

    <div class="hidden border-t border-gray-200 p-4 lg:block">
        <p class="truncate text-sm font-medium text-gray-800">{{ Auth::user()->name }}</p>
        <p class="truncate text-xs text-gray-500">{{ Auth::user()->email }}</p>
        <div class="mt-3 flex items-center justify-between">
            <a href="{{ route('profile.edit') }}" class="text-sm text-indigo-600 hover:text-indigo-800">Mon profil</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-sm text-gray-600 hover:text-gray-900">Déconnexion</button>
            </form>
        </div>
    </div>

    <div x-show="open" x-transition class="border-t border-gray-200 p-4 lg:hidden">
        <p class="truncate text-sm font-medium text-gray-800">{{ Auth::user()->name }}</p>
        <p class="truncate text-xs text-gray-500">{{ Auth::user()->email }}</p>
        <div class="mt-3 flex items-center justify-between">
            <a href="{{ route('profile.edit') }}" @click="open = false" class="text-sm text-indigo-600 hover:text-indigo-800">Mon profil</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-sm text-gray-600 hover:text-gray-900">Déconnexion</button>
            </form>
        </div>
    </div>
</nav>
