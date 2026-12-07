<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold leading-tight text-gray-800">Ajouter un livre</h2></x-slot>
    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('library.books.store') }}" class="space-y-5 rounded-lg bg-white p-6 shadow-sm">
                @csrf
                @foreach ([
                    'title' => ['Titre', 'text', true],
                    'author' => ['Auteur', 'text', false],
                    'publisher' => ['Éditeur', 'text', false],
                    'category' => ['Catégorie', 'text', false],
                    'isbn' => ['ISBN', 'text', false],
                    'copies_total' => ['Nombre d’exemplaires', 'number', true],
                ] as $field => [$label, $type, $required])
                    <div>
                        <label for="{{ $field }}" class="mb-1 block text-sm font-medium text-gray-700">{{ $label }}</label>
                        <input id="{{ $field }}" name="{{ $field }}" type="{{ $type }}" value="{{ old($field, $field === 'copies_total' ? 1 : '') }}" @required($required) @if ($field === 'copies_total') min="1" step="1" @endif class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error($field)<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                @endforeach
                <div class="flex justify-end gap-3">
                    <a href="{{ route('library.index') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm text-gray-700">Annuler</a>
                    <button class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">Ajouter le livre</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
