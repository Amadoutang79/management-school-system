<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">{{ $title }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ $action }}" class="space-y-6 rounded-lg bg-white p-6 shadow-sm">
                @csrf
                @if ($method !== 'POST')
                    @method($method)
                @endif

                @foreach ([
                    'name' => ['Nom complet', 'text'],
                    'phone' => ['Téléphone', 'text'],
                    'email' => ['Courriel', 'email'],
                    'profession' => ['Profession', 'text'],
                    'address' => ['Adresse', 'text'],
                ] as $field => [$label, $type])
                    <div>
                        <label for="{{ $field }}" class="mb-1 block text-sm font-medium text-gray-700">{{ $label }}</label>
                        <input
                            id="{{ $field }}"
                            name="{{ $field }}"
                            type="{{ $type }}"
                            value="{{ old($field, $guardian->$field) }}"
                            @required($field === 'name')
                            class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >
                        @error($field)
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                @endforeach

                @php($selectedStudents = old('student_ids', $guardian->exists ? $guardian->students->modelKeys() : []))
                <div>
                    <label for="student_ids" class="mb-1 block text-sm font-medium text-gray-700">Enfants associés</label>
                    <select id="student_ids" name="student_ids[]" multiple required size="8" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @foreach ($students as $student)
                            <option value="{{ $student->id }}" @selected(in_array($student->id, $selectedStudents))>
                                {{ $student->name }} — {{ $student->registration_number }}
                            </option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-xs text-gray-500">Maintenez Ctrl (Windows) ou Cmd (Mac) pour sélectionner plusieurs enfants.</p>
                    @error('student_ids')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    @error('student_ids.*')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-end gap-3">
                    <a href="{{ route('parents.index') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Annuler</a>
                    <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
