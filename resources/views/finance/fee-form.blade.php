<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold leading-tight text-gray-800">Définir des frais scolaires</h2></x-slot>
    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('finance.fees.store') }}" class="space-y-5 rounded-lg bg-white p-6 shadow-sm">
                @csrf
                @foreach ([
                    'name' => ['Nom des frais', 'text'],
                    'amount' => ['Montant dû par élève', 'number'],
                    'due_on' => ['Date d’échéance', 'date'],
                    'description' => ['Description', 'text'],
                ] as $field => [$label, $type])
                    <div>
                        <label for="{{ $field }}" class="mb-1 block text-sm font-medium text-gray-700">{{ $label }}</label>
                        <input id="{{ $field }}" name="{{ $field }}" type="{{ $type }}" value="{{ old($field) }}" @required(in_array($field, ['name', 'amount'])) @if ($field === 'amount') min="0.01" step="0.01" @endif class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error($field)<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                @endforeach
                <div>
                    <label for="classroom_id" class="mb-1 block text-sm font-medium text-gray-700">Classe (vide = toutes les classes)</label>
                    <select id="classroom_id" name="classroom_id" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Toutes les classes</option>
                        @foreach ($classrooms as $id => $name)
                            <option value="{{ $id }}" @selected((string) old('classroom_id') === (string) $id)>{{ $name }}</option>
                        @endforeach
                    </select>
                    @error('classroom_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="school_year_id" class="mb-1 block text-sm font-medium text-gray-700">Année scolaire</label>
                    <select id="school_year_id" name="school_year_id" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">— Non précisée —</option>
                        @foreach ($schoolYears as $id => $name)
                            <option value="{{ $id }}" @selected((string) old('school_year_id') === (string) $id)>{{ $name }}</option>
                        @endforeach
                    </select>
                    @error('school_year_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="flex justify-end gap-3">
                    <a href="{{ route('finance.index') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm text-gray-700">Annuler</a>
                    <button class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
