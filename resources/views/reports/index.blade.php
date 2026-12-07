<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-100 text-indigo-600">
                <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5l5 5v11a2 2 0 01-2 2z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v5h5"/>
                </svg>
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-900">Rapports et statistiques</h2>
                <p class="text-sm text-gray-500">Synthèse de l'établissement sur la période sélectionnée</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <form method="GET" action="{{ route('reports.index') }}" class="mb-6 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex flex-wrap items-end gap-4">
                    <div>
                        <label for="start_date" class="mb-1 block text-sm font-semibold text-gray-700">Date de début</label>
                        <input id="start_date" name="start_date" type="date" value="{{ $startDate }}" required
                               class="rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="end_date" class="mb-1 block text-sm font-semibold text-gray-700">Date de fin</label>
                        <input id="end_date" name="end_date" type="date" value="{{ $endDate }}" required
                               class="rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                        Afficher
                    </button>
                </div>
                @error('start_date')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
                @error('end_date')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </form>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">Élèves inscrits</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">{{ $studentsTotal }}</p>
                    <p class="mt-1 text-xs text-gray-500">{{ $studentsActive }} actifs · {{ $studentsInactive }} inactifs</p>
                </div>
                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">Présence</p>
                    <p class="mt-2 text-3xl font-bold text-emerald-600">{{ $attendanceRate === null ? '—' : number_format($attendanceRate, 1, ',', ' ').' %' }}</p>
                    <p class="mt-1 text-xs text-gray-500">{{ $attendanceTotal }} pointages sur la période</p>
                </div>
                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">Paiements reçus</p>
                    <p class="mt-2 text-3xl font-bold text-blue-600">{{ number_format((float) $collected, 2, ',', ' ') }}</p>
                    <p class="mt-1 text-xs text-gray-500">Du {{ $startDate }} au {{ $endDate }}</p>
                </div>
                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">Dépenses</p>
                    <p class="mt-2 text-3xl font-bold text-red-600">{{ number_format((float) $expenses, 2, ',', ' ') }}</p>
                    <p class="mt-1 text-xs text-gray-500">Du {{ $startDate }} au {{ $endDate }}</p>
                </div>
            </div>

            <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
                <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-bold text-gray-900">Assiduité</h3>
                    @if ($attendanceTotal > 0)
                        <dl class="mt-4 space-y-3">
                            @foreach ([
                                'present' => ['Présents', 'text-emerald-600'],
                                'absent' => ['Absents', 'text-red-600'],
                                'late' => ['Retards', 'text-amber-600'],
                                'excused' => ['Excusés', 'text-blue-600'],
                            ] as $status => [$label, $color])
                                <div class="flex items-center justify-between border-b border-gray-100 pb-3 last:border-0">
                                    <dt class="text-sm text-gray-600">{{ $label }}</dt>
                                    <dd class="text-sm font-bold {{ $color }}">{{ (int) ($attendance[$status] ?? 0) }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    @else
                        <p class="mt-4 text-sm text-gray-500">Aucun pointage enregistré pour cette période.</p>
                    @endif
                </section>

                <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-bold text-gray-900">Finances de la période</h3>
                    <dl class="mt-4 space-y-3">
                        <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                            <dt class="text-sm text-gray-600">Paiements reçus</dt>
                            <dd class="font-bold text-blue-700">{{ number_format((float) $collected, 2, ',', ' ') }}</dd>
                        </div>
                        <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                            <dt class="text-sm text-gray-600">Dépenses enregistrées</dt>
                            <dd class="font-bold text-red-700">{{ number_format((float) $expenses, 2, ',', ' ') }}</dd>
                        </div>
                        <div class="flex items-center justify-between pt-1">
                            <dt class="font-semibold text-gray-900">Solde net de la période</dt>
                            <dd class="text-xl font-bold {{ ((float) $collected - (float) $expenses) >= 0 ? 'text-emerald-700' : 'text-red-700' }}">
                                {{ number_format((float) $collected - (float) $expenses, 2, ',', ' ') }}
                            </dd>
                        </div>
                    </dl>
                </section>
            </div>

            <section class="mt-6 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Effectifs par classe</h3>
                        <p class="text-sm text-gray-500">{{ $teachersTotal }} enseignants · {{ $staffTotal }} membres du personnel actifs</p>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('reports.export', ['type' => 'students', 'start_date' => $startDate, 'end_date' => $endDate]) }}"
                           class="rounded-lg border border-gray-300 px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                            Export élèves
                        </a>
                        <a href="{{ route('reports.export', ['type' => 'payments', 'start_date' => $startDate, 'end_date' => $endDate]) }}"
                           class="rounded-lg border border-gray-300 px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                            Export paiements
                        </a>
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @forelse ($classrooms as $classroom)
                        <div class="flex items-center justify-between rounded-lg border border-gray-100 bg-gray-50 px-4 py-3">
                            <span class="font-medium text-gray-700">{{ $classroom->name }}</span>
                            <span class="rounded-full bg-indigo-100 px-3 py-1 text-sm font-bold text-indigo-700">
                                {{ $classroom->students_count }} élèves
                            </span>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">Aucune classe enregistrée.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
