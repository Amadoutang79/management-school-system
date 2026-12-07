<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Frais et paiements</h2>
            <div class="flex gap-2">
                <a href="{{ route('finance.fees.create') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Définir des frais</a>
                <a href="{{ route('finance.payments.create') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Enregistrer un paiement</a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-5 px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="rounded-md bg-green-50 p-4 text-sm text-green-800">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="rounded-md bg-red-50 p-4 text-sm text-red-700">{{ $errors->first() }}</div>
            @endif

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div class="rounded-lg bg-white p-5 shadow-sm">
                    <p class="text-sm text-gray-500">Total encaissé</p>
                    <p class="mt-1 text-2xl font-semibold text-gray-900">{{ number_format((float) $totalCollected, 2, ',', ' ') }}</p>
                </div>
                <div class="rounded-lg bg-white p-5 shadow-sm">
                    <p class="text-sm text-gray-500">Solde estimé à recouvrer</p>
                    <p class="mt-1 text-2xl font-semibold text-gray-900">{{ number_format((float) $totalOutstanding, 2, ',', ' ') }}</p>
                </div>
                <div class="rounded-lg bg-white p-5 shadow-sm">
                    <p class="text-sm text-gray-500">Dépenses enregistrées</p>
                    <p class="mt-1 text-2xl font-semibold text-gray-900">{{ number_format((float) $totalExpenses, 2, ',', ' ') }}</p>
                </div>
            </div>

            <section class="overflow-hidden rounded-lg bg-white shadow-sm">
                <h3 class="px-6 py-4 font-semibold text-gray-900">Tarifs scolaires</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50"><tr>
                            @foreach (['Frais', 'Classe', 'Année scolaire', 'Tarif par élève', 'Encaissé', 'Solde estimé', 'Échéance'] as $heading)
                                <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">{{ $heading }}</th>
                            @endforeach
                        </tr></thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($fees as $fee)
                                <tr>
                                    <td class="px-5 py-3 text-sm text-gray-700">{{ $fee['name'] }}</td>
                                    <td class="px-5 py-3 text-sm text-gray-700">{{ $fee['classroom'] }}</td>
                                    <td class="px-5 py-3 text-sm text-gray-700">{{ $fee['school_year'] }}</td>
                                    <td class="px-5 py-3 text-sm text-gray-700">{{ number_format($fee['amount'], 2, ',', ' ') }}</td>
                                    <td class="px-5 py-3 text-sm text-gray-700">{{ number_format($fee['collected'], 2, ',', ' ') }}</td>
                                    <td class="px-5 py-3 text-sm text-gray-700">{{ number_format($fee['balance'], 2, ',', ' ') }}</td>
                                    <td class="px-5 py-3 text-sm text-gray-700">{{ $fee['due_on'] }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="px-5 py-6 text-center text-sm text-gray-500">Aucun tarif défini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="overflow-hidden rounded-lg bg-white shadow-sm">
                <h3 class="px-6 py-4 font-semibold text-gray-900">Historique des paiements</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50"><tr>
                            @foreach (['Reçu', 'Date', 'Élève', 'Frais', 'Montant', 'Moyen'] as $heading)
                                <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">{{ $heading }}</th>
                            @endforeach
                            <th class="px-5 py-3"></th>
                        </tr></thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($payments as $payment)
                                <tr>
                                    <td class="px-5 py-3 text-sm text-gray-700">{{ $payment->receipt_number }}</td>
                                    <td class="px-5 py-3 text-sm text-gray-700">{{ $payment->paid_at->format('d/m/Y') }}</td>
                                    <td class="px-5 py-3 text-sm text-gray-700">{{ $payment->student->name }}</td>
                                    <td class="px-5 py-3 text-sm text-gray-700">{{ $payment->fee->name }}</td>
                                    <td class="px-5 py-3 text-sm text-gray-700">{{ number_format((float) $payment->amount, 2, ',', ' ') }}</td>
                                    <td class="px-5 py-3 text-sm text-gray-700">{{ \App\Models\FeePayment::METHODS[$payment->method] }}</td>
                                    <td class="px-5 py-3 text-right text-sm"><a class="font-medium text-indigo-600 hover:text-indigo-800" href="{{ route('finance.receipt', $payment) }}">Reçu</a></td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="px-5 py-6 text-center text-sm text-gray-500">Aucun paiement enregistré.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="border-t border-gray-200 px-6 py-4">{{ $payments->links() }}</div>
            </section>
        </div>
    </div>
</x-app-layout>
