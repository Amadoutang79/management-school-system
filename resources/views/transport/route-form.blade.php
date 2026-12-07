<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold leading-tight text-gray-800">Créer un circuit de transport</h2></x-slot>
    <div class="py-8"><div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('transport.routes.store') }}" class="space-y-5 rounded-lg bg-white p-6 shadow-sm">
            @csrf
            @foreach (['name' => ['Nom du circuit', 'text'], 'driver_name' => ['Chauffeur', 'text'], 'vehicle_registration' => ['Immatriculation du véhicule', 'text'], 'capacity' => ['Capacité en élèves', 'number'], 'monthly_fee' => ['Frais mensuels par élève', 'number']] as $field => [$label, $type])
                <div><label for="{{ $field }}" class="mb-1 block text-sm font-medium text-gray-700">{{ $label }}</label><input id="{{ $field }}" name="{{ $field }}" type="{{ $type }}" value="{{ old($field) }}" @required(in_array($field, ['name', 'capacity', 'monthly_fee'])) @if ($field === 'capacity') min="1" step="1" @elseif ($field === 'monthly_fee') min="0" step="0.01" @endif class="block w-full rounded-md border-gray-300 shadow-sm">@error($field)<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
            @endforeach
            <div><label for="stops" class="mb-1 block text-sm font-medium text-gray-700">Arrêts et itinéraire</label><textarea id="stops" name="stops" rows="3" required class="block w-full rounded-md border-gray-300 shadow-sm">{{ old('stops') }}</textarea>@error('stops')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
            <div><label for="school_year_id" class="mb-1 block text-sm font-medium text-gray-700">Année scolaire</label><select id="school_year_id" name="school_year_id" class="block w-full rounded-md border-gray-300 shadow-sm"><option value="">— Non précisée —</option>@foreach ($schoolYears as $id => $name)<option value="{{ $id }}" @selected((string) old('school_year_id') === (string) $id)>{{ $name }}</option>@endforeach</select></div>
            <div class="flex justify-end gap-3"><a href="{{ route('transport.index') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm text-gray-700">Annuler</a><button class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">Créer le circuit</button></div>
        </form>
    </div></div>
</x-app-layout>
