<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold leading-tight text-gray-800">Créer un menu de cantine</h2></x-slot>
    <div class="py-8"><div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('canteen.menus.store') }}" class="space-y-5 rounded-lg bg-white p-6 shadow-sm">
            @csrf
            <div><label for="name" class="mb-1 block text-sm font-medium text-gray-700">Nom du menu / repas</label><input id="name" name="name" value="{{ old('name') }}" required class="block w-full rounded-md border-gray-300 shadow-sm">@error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
            <div><label for="menu_date" class="mb-1 block text-sm font-medium text-gray-700">Date</label><input id="menu_date" name="menu_date" type="date" value="{{ old('menu_date', today()->toDateString()) }}" required class="block w-full rounded-md border-gray-300 shadow-sm">@error('menu_date')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
            <div><label for="description" class="mb-1 block text-sm font-medium text-gray-700">Description du repas</label><textarea id="description" name="description" rows="3" class="block w-full rounded-md border-gray-300 shadow-sm">{{ old('description') }}</textarea>@error('description')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
            <div><label for="price" class="mb-1 block text-sm font-medium text-gray-700">Prix par portion</label><input id="price" name="price" type="number" min="0" step="0.01" value="{{ old('price', 0) }}" required class="block w-full rounded-md border-gray-300 shadow-sm">@error('price')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
            <div><label for="servings_total" class="mb-1 block text-sm font-medium text-gray-700">Nombre de portions disponibles</label><input id="servings_total" name="servings_total" type="number" min="1" step="1" value="{{ old('servings_total', 1) }}" required class="block w-full rounded-md border-gray-300 shadow-sm">@error('servings_total')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
            <div class="flex justify-end gap-3"><a href="{{ route('canteen.index') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm text-gray-700">Annuler</a><button class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">Créer le menu</button></div>
        </form>
    </div></div>
</x-app-layout>
