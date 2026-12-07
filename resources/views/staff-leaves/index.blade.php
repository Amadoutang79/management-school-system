<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Congés du personnel</h2>
            <a href="{{ route('staff-leaves.create') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Nouvelle demande</a>
        </div>
    </x-slot>
    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-4 px-4 sm:px-6 lg:px-8">
            @if (session('status'))<div role="status" class="rounded-md bg-green-50 p-4 text-sm text-green-800">{{ session('status') }}</div>@endif
            @if ($errors->any())<div role="alert" class="rounded-md bg-red-50 p-4 text-sm text-red-700">{{ $errors->first() }}</div>@endif
            <div class="overflow-hidden rounded-lg bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50"><tr>
                            @foreach (['Personnel', 'Type', 'Du', 'Au', 'Motif', 'Statut', 'Décision par'] as $heading)
                                <th class="px-5 py-3 text-left text-xs font-medium uppercase text-gray-500">{{ $heading }}</th>
                            @endforeach
                            <th class="px-5 py-3"></th>
                        </tr></thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($leaves as $leave)
                                <tr>
                                    <td class="px-5 py-3 text-sm text-gray-700">{{ $leave->staffMember->name }}</td>
                                    <td class="px-5 py-3 text-sm text-gray-700">{{ \App\Models\StaffLeave::TYPES[$leave->leave_type] }}</td>
                                    <td class="px-5 py-3 text-sm text-gray-700">{{ $leave->starts_on->format('d/m/Y') }}</td>
                                    <td class="px-5 py-3 text-sm text-gray-700">{{ $leave->ends_on->format('d/m/Y') }}</td>
                                    <td class="max-w-xs truncate px-5 py-3 text-sm text-gray-700">{{ $leave->reason ?: '—' }}</td>
                                    <td class="px-5 py-3 text-sm text-gray-700">{{ ['pending' => 'En attente', 'approved' => 'Approuvé', 'rejected' => 'Refusé'][$leave->status] }}</td>
                                    <td class="px-5 py-3 text-sm text-gray-700">{{ $leave->reviewedBy?->name ?? '—' }}</td>
                                    <td class="whitespace-nowrap px-5 py-3 text-right">
                                        @if ($leave->status === 'pending')
                                            <form method="POST" action="{{ route('staff-leaves.decide', $leave) }}" class="inline">
                                                @csrf
                                                <input type="hidden" name="status" value="approved">
                                                <button class="text-xs font-semibold text-green-700 hover:text-green-900">Approuver</button>
                                            </form>
                                            <form method="POST" action="{{ route('staff-leaves.decide', $leave) }}" class="ml-3 inline">
                                                @csrf
                                                <input type="hidden" name="status" value="rejected">
                                                <button class="text-xs font-semibold text-red-600 hover:text-red-800">Refuser</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="8" class="px-5 py-8 text-center text-sm text-gray-500">Aucune demande de congé.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="border-t border-gray-200 px-6 py-4">{{ $leaves->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
