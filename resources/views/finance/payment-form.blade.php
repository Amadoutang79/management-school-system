<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold leading-tight text-gray-800">Enregistrer un paiement</h2></x-slot>
    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('finance.payments.store') }}" class="space-y-5 rounded-lg bg-white p-6 shadow-sm">
                @csrf
                <div>
                    <label for="school_fee_id" class="mb-1 block text-sm font-medium text-gray-700">Frais</label>
                    <select id="school_fee_id" name="school_fee_id" required class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">— Sélectionner —</option>
                        @foreach ($fees as $fee)
                            <option value="{{ $fee->id }}" @selected((string) old('school_fee_id') === (string) $fee->id)>{{ $fee->name }} — {{ $fee->classroom?->name ?? 'Toutes les classes' }} ({{ number_format((float) $fee->amount, 2, ',', ' ') }})</option>
                        @endforeach
                    </select>
                    @error('school_fee_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="student_id" class="mb-1 block text-sm font-medium text-gray-700">Élève</label>
                    <select id="student_id" name="student_id" required class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">— Sélectionner —</option>
                        @foreach ($students as $student)
                            <option value="{{ $student->id }}" @selected((string) old('student_id') === (string) $student->id)>{{ $student->name }} — {{ $student->classroom?->name ?? 'Sans classe' }}</option>
                        @endforeach
                    </select>
                    @error('student_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="amount" class="mb-1 block text-sm font-medium text-gray-700">Montant versé</label>
                    <input id="amount" name="amount" type="number" min="0.01" step="0.01" value="{{ old('amount') }}" required class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('amount')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="paid_at" class="mb-1 block text-sm font-medium text-gray-700">Date du paiement</label>
                    <input id="paid_at" name="paid_at" type="date" value="{{ old('paid_at', today()->toDateString()) }}" required class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('paid_at')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="method" class="mb-1 block text-sm font-medium text-gray-700">Moyen de paiement</label>
                    <select id="method" name="method" required class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @foreach ($methods as $key => $label)
                            <option value="{{ $key }}" @selected(old('method', 'cash') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('method')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="reference" class="mb-1 block text-sm font-medium text-gray-700">Référence de transaction (facultatif)</label>
                    <input id="reference" name="reference" value="{{ old('reference') }}" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('reference')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="flex justify-end gap-3">
                    <a href="{{ route('finance.index') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm text-gray-700">Annuler</a>
                    <button class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">Enregistrer et générer le reçu</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
