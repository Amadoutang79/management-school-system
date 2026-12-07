<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold leading-tight text-gray-800">Créer une fiche de paie</h2></x-slot>
    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('payroll.store') }}" class="space-y-5 rounded-lg bg-white p-6 shadow-sm">
                @csrf
                <div>
                    <label for="staff_member_id" class="mb-1 block text-sm font-medium text-gray-700">Membre du personnel</label>
                    <select id="staff_member_id" name="staff_member_id" required class="block w-full rounded-md border-gray-300 shadow-sm">
                        <option value="">— Sélectionner —</option>
                        @foreach ($staffMembers as $staff)
                            <option value="{{ $staff->id }}" @selected((string) old('staff_member_id') === (string) $staff->id)>{{ $staff->name }} — {{ $staff->position }}</option>
                        @endforeach
                    </select>
                    @error('staff_member_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    @if ($staffMembers->isEmpty())<p class="mt-1 text-sm text-amber-700">Ajoutez d’abord un membre du personnel actif.</p>@endif
                </div>
                <div>
                    <label for="pay_period" class="mb-1 block text-sm font-medium text-gray-700">Mois de paie</label>
                    <input id="pay_period" name="pay_period" type="month" value="{{ old('pay_period', $period) }}" required class="block w-full rounded-md border-gray-300 shadow-sm">
                    @error('pay_period')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="gross_salary" class="mb-1 block text-sm font-medium text-gray-700">Salaire brut</label>
                    <input id="gross_salary" name="gross_salary" type="number" min="0.01" step="0.01" value="{{ old('gross_salary') }}" required class="block w-full rounded-md border-gray-300 shadow-sm">
                    @error('gross_salary')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="deductions" class="mb-1 block text-sm font-medium text-gray-700">Retenues</label>
                    <input id="deductions" name="deductions" type="number" min="0" step="0.01" value="{{ old('deductions', 0) }}" class="block w-full rounded-md border-gray-300 shadow-sm">
                    @error('deductions')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="reference" class="mb-1 block text-sm font-medium text-gray-700">Référence interne (facultatif)</label>
                    <input id="reference" name="reference" value="{{ old('reference') }}" class="block w-full rounded-md border-gray-300 shadow-sm">
                    @error('reference')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <p class="rounded-md bg-amber-50 p-3 text-sm text-amber-800">Cette fiche sert au suivi interne; elle n’effectue pas de virement bancaire.</p>
                <div class="flex justify-end gap-3">
                    <a href="{{ route('payroll.index') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm text-gray-700">Annuler</a>
                    <button class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">Créer la fiche</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
