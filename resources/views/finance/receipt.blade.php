<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Reçu de paiement</h2>
            <button type="button" onclick="window.print()" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white print:hidden">Imprimer / PDF</button>
        </div>
    </x-slot>
    <div class="py-8">
        <article class="mx-auto max-w-2xl space-y-5 rounded-lg bg-white p-8 shadow-sm print:shadow-none">
            <div class="border-b border-gray-200 pb-4 text-center">
                <h1 class="text-2xl font-bold text-gray-900">Reçu de paiement scolaire</h1>
                <p class="mt-2 text-sm text-gray-500">Reçu n° {{ $payment->receipt_number }}</p>
            </div>
            <dl class="grid grid-cols-2 gap-4 text-sm">
                <dt class="text-gray-500">Élève</dt><dd class="font-medium text-gray-900">{{ $payment->student->name }} ({{ $payment->student->registration_number }})</dd>
                <dt class="text-gray-500">Frais</dt><dd class="font-medium text-gray-900">{{ $payment->fee->name }}</dd>
                <dt class="text-gray-500">Classe</dt><dd class="font-medium text-gray-900">{{ $payment->fee->classroom?->name ?? 'Toutes les classes' }}</dd>
                <dt class="text-gray-500">Année scolaire</dt><dd class="font-medium text-gray-900">{{ $payment->fee->schoolYear?->name ?? '—' }}</dd>
                <dt class="text-gray-500">Date</dt><dd class="font-medium text-gray-900">{{ $payment->paid_at->format('d/m/Y') }}</dd>
                <dt class="text-gray-500">Montant payé</dt><dd class="font-semibold text-gray-900">{{ number_format((float) $payment->amount, 2, ',', ' ') }}</dd>
                <dt class="text-gray-500">Moyen</dt><dd class="font-medium text-gray-900">{{ \App\Models\FeePayment::METHODS[$payment->method] }}</dd>
                <dt class="text-gray-500">Référence</dt><dd class="font-medium text-gray-900">{{ $payment->reference ?: '—' }}</dd>
                <dt class="text-gray-500">Enregistré par</dt><dd class="font-medium text-gray-900">{{ $payment->receivedBy?->name ?? '—' }}</dd>
            </dl>
            <p class="border-t border-gray-200 pt-4 text-center text-xs text-gray-500">Ce reçu confirme uniquement le montant indiqué ci-dessus.</p>
            <div class="flex justify-end print:hidden">
                <a href="{{ route('finance.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">Retour aux paiements</a>
            </div>
        </article>
    </div>
</x-app-layout>
