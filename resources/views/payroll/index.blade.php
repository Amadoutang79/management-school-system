<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Paie du personnel</h2>
            <a href="{{ route('payroll.create') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Créer une fiche de paie</a>
        </div>
    </x-slot>
    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-4 px-4 sm:px-6 lg:px-8">
            @if (session('status'))<div role="status" class="rounded-md bg-green-50 p-4 text-sm text-green-800">{{ session('status') }}</div>@endif
            @if ($errors->any())<div role="alert" class="rounded-md bg-red-50 p-4 text-sm text-red-700">{{ $errors->first() }}</div>@endif
            <div class="rounded-lg bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Salaires nets en attente</p>
                <p class="mt-1 text-2xl font-semibold text-gray-900">{{ number_format((float) $pendingTotal, 2, ',', ' ') }}</p>
            </div>
            <div class="overflow-hidden rounded-lg bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50"><tr>
                            @foreach (['Période', 'Personnel', 'Brut', 'Retenues', 'Net à payer', 'Statut', 'Date payée'] as $heading)
                                <th class="px-5 py-3 text-left text-xs font-medium uppercase text-gray-500">{{ $heading }}</th>
                            @endforeach
                            <th class="px-5 py-3"></th>
                        </tr></thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($payments as $payment)
                                <tr>
                                    <td class="px-5 py-3 text-sm text-gray-700">{{ $payment->pay_period }}</td>
                                    <td class="px-5 py-3 text-sm text-gray-700">{{ $payment->staffMember->name }}</td>
                                    <td class="px-5 py-3 text-sm text-gray-700">{{ number_format((float) $payment->gross_salary, 2, ',', ' ') }}</td>
                                    <td class="px-5 py-3 text-sm text-gray-700">{{ number_format((float) $payment->deductions, 2, ',', ' ') }}</td>
                                    <td class="px-5 py-3 text-sm font-semibold text-gray-800">{{ number_format((float) $payment->net_salary, 2, ',', ' ') }}</td>
                                    <td class="px-5 py-3 text-sm"><span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $payment->status === 'paid' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">{{ $payment->status === 'paid' ? 'Payée' : 'À payer' }}</span></td>
                                    <td class="px-5 py-3 text-sm text-gray-700">{{ $payment->paid_on?->format('d/m/Y') ?? '—' }}</td>
                                    <td class="px-5 py-3 text-right">
                                        @if ($payment->status === 'pending')
                                            <form method="POST" action="{{ route('payroll.mark-paid', $payment) }}" class="flex min-w-64 flex-wrap items-center justify-end gap-2">
                                                @csrf
                                                <input type="hidden" name="paid_on" value="{{ today()->toDateString() }}">
                                                <select name="payment_method" aria-label="Moyen de paiement" required class="rounded-md border-gray-300 py-1 text-xs">
                                                    @foreach (\App\Models\PayrollPayment::METHODS as $method => $label)
                                                        <option value="{{ $method }}">{{ $label }}</option>
                                                    @endforeach
                                                </select>
                                                <input name="reference" aria-label="Référence" placeholder="Référence" class="w-28 rounded-md border-gray-300 py-1 text-xs">
                                                <button class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Marquer payée</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="8" class="px-5 py-8 text-center text-sm text-gray-500">Aucune fiche de paie enregistrée.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="border-t border-gray-200 px-6 py-4">{{ $payments->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
