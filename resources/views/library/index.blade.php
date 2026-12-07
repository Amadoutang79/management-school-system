<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Bibliothèque</h2>
            <div class="flex gap-2">
                <a href="{{ route('library.books.create') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700">Ajouter un livre</a>
                <a href="{{ route('library.loans.create') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">Enregistrer un emprunt</a>
            </div>
        </div>
    </x-slot>
    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-5 px-4 sm:px-6 lg:px-8">
            @if (session('status'))<div class="rounded-md bg-green-50 p-4 text-sm text-green-800">{{ session('status') }}</div>@endif
            @if ($errors->any())<div class="rounded-md bg-red-50 p-4 text-sm text-red-700">{{ $errors->first() }}</div>@endif
            <section class="overflow-hidden rounded-lg bg-white shadow-sm">
                <h3 class="px-6 py-4 font-semibold text-gray-900">Catalogue</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50"><tr>
                            @foreach (['Titre', 'Auteur', 'Catégorie', 'ISBN', 'Exemplaires', 'Disponibles'] as $heading)
                                <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">{{ $heading }}</th>
                            @endforeach
                        </tr></thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($books as $book)
                                <tr>
                                    <td class="px-5 py-3 text-sm text-gray-700">{{ $book->title }}</td>
                                    <td class="px-5 py-3 text-sm text-gray-700">{{ $book->author ?: '—' }}</td>
                                    <td class="px-5 py-3 text-sm text-gray-700">{{ $book->category ?: '—' }}</td>
                                    <td class="px-5 py-3 text-sm text-gray-700">{{ $book->isbn ?: '—' }}</td>
                                    <td class="px-5 py-3 text-sm text-gray-700">{{ $book->copies_total }}</td>
                                    <td class="px-5 py-3 text-sm text-gray-700">{{ max(0, $book->copies_total - $book->active_loans) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-5 py-6 text-center text-sm text-gray-500">Aucun livre dans le catalogue.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="border-t border-gray-200 px-6 py-4">{{ $books->links() }}</div>
            </section>
            <section class="overflow-hidden rounded-lg bg-white shadow-sm">
                <h3 class="px-6 py-4 font-semibold text-gray-900">Emprunts en cours</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50"><tr>
                            @foreach (['Livre', 'Élève', 'Emprunté le', 'Retour prévu', 'Statut'] as $heading)
                                <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">{{ $heading }}</th>
                            @endforeach
                            <th class="px-5 py-3"></th>
                        </tr></thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($loans as $loan)
                                @php($overdue = $loan->due_at->lt(today()))
                                <tr>
                                    <td class="px-5 py-3 text-sm text-gray-700">{{ $loan->book->title }}</td>
                                    <td class="px-5 py-3 text-sm text-gray-700">{{ $loan->student->name }}</td>
                                    <td class="px-5 py-3 text-sm text-gray-700">{{ $loan->loaned_at->format('d/m/Y') }}</td>
                                    <td class="px-5 py-3 text-sm text-gray-700">{{ $loan->due_at->format('d/m/Y') }}</td>
                                    <td class="px-5 py-3 text-sm {{ $overdue ? 'font-semibold text-red-600' : 'text-gray-700' }}">{{ $overdue ? 'En retard' : 'En cours' }}</td>
                                    <td class="px-5 py-3 text-right">
                                        <form method="POST" action="{{ route('library.loans.return', $loan) }}" onsubmit="return confirm('Confirmer le retour de ce livre ?')">
                                            @csrf
                                            <button class="text-sm font-medium text-indigo-600 hover:text-indigo-800">Enregistrer le retour</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-5 py-6 text-center text-sm text-gray-500">Aucun emprunt en cours.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="border-t border-gray-200 px-6 py-4">{{ $loans->links() }}</div>
            </section>
        </div>
    </div>
</x-app-layout>
