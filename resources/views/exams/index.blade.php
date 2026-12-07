<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Examens et concours</h2>
            <a href="{{ route('exams.create') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Programmer un examen</a>
        </div>
    </x-slot>
    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-4 px-4 sm:px-6 lg:px-8">
            @if (session('status'))<div class="rounded-md bg-green-50 p-4 text-sm text-green-800">{{ session('status') }}</div>@endif
            @if ($errors->any())<div class="rounded-md bg-red-50 p-4 text-sm text-red-700">{{ $errors->first() }}</div>@endif
            <div class="overflow-hidden rounded-lg bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50"><tr>
                            @foreach (['Épreuve', 'Session', 'Classe', 'Matière', 'Date', 'Horaire', 'Salle', 'Statut'] as $heading)
                                <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">{{ $heading }}</th>
                            @endforeach
                            <th class="px-5 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Actions</th>
                        </tr></thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($exams as $exam)
                                <tr>
                                    <td class="whitespace-nowrap px-5 py-3 text-sm text-gray-700">{{ $exam->name }}</td>
                                    <td class="whitespace-nowrap px-5 py-3 text-sm text-gray-700">{{ $exam->session }}</td>
                                    <td class="whitespace-nowrap px-5 py-3 text-sm text-gray-700">{{ $exam->classroom->name }}</td>
                                    <td class="whitespace-nowrap px-5 py-3 text-sm text-gray-700">{{ $exam->subject->name }}</td>
                                    <td class="whitespace-nowrap px-5 py-3 text-sm text-gray-700">{{ $exam->exam_date->format('d/m/Y') }}</td>
                                    <td class="whitespace-nowrap px-5 py-3 text-sm text-gray-700">{{ substr($exam->starts_at, 0, 5) }}–{{ substr($exam->ends_at, 0, 5) }}</td>
                                    <td class="whitespace-nowrap px-5 py-3 text-sm text-gray-700">{{ $exam->room ?: '—' }}</td>
                                    <td class="whitespace-nowrap px-5 py-3 text-sm text-gray-700">{{ $exam->status === 'published' ? 'Résultats publiés' : ($exam->status === 'cancelled' ? 'Annulé' : 'Programmé') }}</td>
                                    <td class="whitespace-nowrap px-5 py-3 text-right text-sm">
                                        @if ($exam->status === 'scheduled')
                                            <a href="{{ route('grades.create', ['exam_id' => $exam->id]) }}" class="font-medium text-indigo-600 hover:text-indigo-800">Saisir les notes</a>
                                            @if ($exam->grades_count > 0)
                                                <form method="POST" action="{{ route('exams.publish', $exam) }}" class="ml-3 inline" onsubmit="return confirm('Publier les résultats de cette épreuve ?')">
                                                    @csrf
                                                    <button class="font-medium text-green-700 hover:text-green-900">Publier</button>
                                                </form>
                                            @endif
                                            <a href="{{ route('exams.edit', $exam) }}" class="ml-3 font-medium text-gray-600 hover:text-gray-900">Modifier</a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="9" class="px-5 py-8 text-center text-sm text-gray-500">Aucun examen programmé.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="border-t border-gray-200 px-6 py-4">{{ $exams->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
