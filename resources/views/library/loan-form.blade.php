<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold leading-tight text-gray-800">Enregistrer un emprunt</h2></x-slot>
    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('library.loan') }}" class="space-y-5 rounded-lg bg-white p-6 shadow-sm">
                @csrf
                <div>
                    <label for="book_id" class="mb-1 block text-sm font-medium text-gray-700">Livre</label>
                    <select id="book_id" name="book_id" required class="block w-full rounded-md border-gray-300 shadow-sm">
                        <option value="">— Sélectionner —</option>
                        @foreach ($books as $book)
                            <option value="{{ $book->id }}" @selected((string) old('book_id') === (string) $book->id)>{{ $book->title }} — {{ $book->author ?: 'Auteur non précisé' }}</option>
                        @endforeach
                    </select>
                    @error('book_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="student_id" class="mb-1 block text-sm font-medium text-gray-700">Élève</label>
                    <select id="student_id" name="student_id" required class="block w-full rounded-md border-gray-300 shadow-sm">
                        <option value="">— Sélectionner —</option>
                        @foreach ($students as $student)
                            <option value="{{ $student->id }}" @selected((string) old('student_id') === (string) $student->id)>{{ $student->name }}</option>
                        @endforeach
                    </select>
                    @error('student_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="loaned_at" class="mb-1 block text-sm font-medium text-gray-700">Date d’emprunt</label>
                    <input id="loaned_at" name="loaned_at" type="date" value="{{ old('loaned_at', today()->toDateString()) }}" required class="block w-full rounded-md border-gray-300 shadow-sm">
                    @error('loaned_at')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="due_at" class="mb-1 block text-sm font-medium text-gray-700">Date de retour prévue</label>
                    <input id="due_at" name="due_at" type="date" value="{{ old('due_at', today()->addDays(14)->toDateString()) }}" required class="block w-full rounded-md border-gray-300 shadow-sm">
                    @error('due_at')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="flex justify-end gap-3">
                    <a href="{{ route('library.index') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm text-gray-700">Annuler</a>
                    <button class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">Enregistrer l’emprunt</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
