<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    public function index(): View
    {
        $rows = Expense::latest('spent_at')->paginate(20)->through(
            fn (Expense $expense) => [
                'spent_at' => $expense->spent_at->format('d/m/Y'),
                'category' => $expense->category,
                'description' => $expense->description ?: '—',
                'vendor' => $expense->vendor ?: '—',
                'amount' => number_format((float) $expense->amount, 2, ',', ' '),
                'edit_url' => route('expenses.edit', $expense),
                'delete_url' => route('expenses.destroy', $expense),
            ]
        );

        return view('school.index', [
            'title' => 'Dépenses et comptabilité',
            'createRoute' => 'expenses.create',
            'columns' => [
                'spent_at' => 'Date',
                'category' => 'Catégorie',
                'description' => 'Description',
                'vendor' => 'Fournisseur',
                'amount' => 'Montant',
            ],
            'rows' => $rows,
        ]);
    }

    public function create(): View
    {
        return $this->form(new Expense());
    }

    public function store(Request $request): RedirectResponse
    {
        Expense::create([
            ...$this->validated($request),
            'recorded_by' => $request->user()->id,
        ]);

        return redirect()->route('expenses.index')->with('status', 'Dépense enregistrée.');
    }

    public function edit(Expense $expense): View
    {
        return $this->form($expense);
    }

    public function update(Request $request, Expense $expense): RedirectResponse
    {
        $expense->update($this->validated($request));

        return redirect()->route('expenses.index')->with('status', 'Dépense modifiée.');
    }

    public function destroy(Expense $expense): RedirectResponse
    {
        $expense->delete();

        return redirect()->route('expenses.index')->with('status', 'Dépense supprimée.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'category' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'gt:0', 'max:99999999'],
            'spent_at' => ['required', 'date'],
            'vendor' => ['nullable', 'string', 'max:255'],
            'reference' => ['nullable', 'string', 'max:255'],
        ]);
    }

    private function form(Expense $expense): View
    {
        $editing = $expense->exists;

        return view('school.form', [
            'title' => $editing ? 'Modifier une dépense' : 'Enregistrer une dépense',
            'action' => $editing ? route('expenses.update', $expense) : route('expenses.store'),
            'method' => $editing ? 'PUT' : 'POST',
            'record' => $expense,
            'fields' => [
                'category' => ['label' => 'Catégorie', 'type' => 'text', 'required' => true],
                'description' => ['label' => 'Description', 'type' => 'text'],
                'amount' => [
                    'label' => 'Montant',
                    'type' => 'number',
                    'required' => true,
                    'attributes' => ['min' => '0.01', 'step' => '0.01'],
                ],
                'spent_at' => ['label' => 'Date de la dépense', 'type' => 'date', 'required' => true],
                'vendor' => ['label' => 'Fournisseur', 'type' => 'text'],
                'reference' => ['label' => 'Référence', 'type' => 'text'],
            ],
        ]);
    }
}
