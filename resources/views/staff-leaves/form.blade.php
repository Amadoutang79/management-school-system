<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold leading-tight text-gray-800">Enregistrer une demande de congé</h2></x-slot>
    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('staff-leaves.store') }}" class="space-y-5 rounded-lg bg-white p-6 shadow-sm">
                @csrf
                <div>
                    <label for="staff_member_id" class="mb-1 block text-sm font-medium text-gray-700">Membre du personnel</label>
                    <select id="staff_member_id" name="staff_member_id" required class="block w-full rounded-md border-gray-300 shadow-sm"><option value="">— Sélectionner —</option>@foreach ($staffMembers as $id => $name)<option value="{{ $id }}" @selected((string) old('staff_member_id') === (string) $id)>{{ $name }}</option>@endforeach</select>
                    @error('staff_member_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="leave_type" class="mb-1 block text-sm font-medium text-gray-700">Type de congé</label>
                    <select id="leave_type" name="leave_type" required class="block w-full rounded-md border-gray-300 shadow-sm">@foreach ($types as $key => $label)<option value="{{ $key }}" @selected(old('leave_type') === $key)>{{ $label }}</option>@endforeach</select>
                    @error('leave_type')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div><label for="starts_on" class="mb-1 block text-sm font-medium text-gray-700">Début</label><input id="starts_on" name="starts_on" type="date" value="{{ old('starts_on') }}" required class="block w-full rounded-md border-gray-300 shadow-sm">@error('starts_on')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
                    <div><label for="ends_on" class="mb-1 block text-sm font-medium text-gray-700">Fin</label><input id="ends_on" name="ends_on" type="date" value="{{ old('ends_on') }}" required class="block w-full rounded-md border-gray-300 shadow-sm">@error('ends_on')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
                </div>
                <div><label for="reason" class="mb-1 block text-sm font-medium text-gray-700">Motif (facultatif)</label><textarea id="reason" name="reason" rows="3" class="block w-full rounded-md border-gray-300 shadow-sm">{{ old('reason') }}</textarea>@error('reason')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
                <div class="flex justify-end gap-3"><a href="{{ route('staff-leaves.index') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm text-gray-700">Annuler</a><button class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">Enregistrer la demande</button></div>
            </form>
        </div>
    </div>
</x-app-layout>
