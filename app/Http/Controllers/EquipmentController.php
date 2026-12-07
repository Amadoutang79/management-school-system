<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EquipmentController extends Controller
{
    public function index(): View
    {
        $rows = Equipment::orderBy('name')->paginate(15)->through(fn (Equipment $item) => [
            'name' => $item->name,
            'category' => $item->category,
            'quantity' => $item->quantity,
            'location' => $item->location ?: '—',
            'condition' => ['good' => 'Bon état', 'maintenance' => 'En réparation', 'damaged' => 'Endommagé'][$item->condition],
            'edit_url' => route('equipment.edit', $item),
            'delete_url' => route('equipment.destroy', $item),
        ]);

        return view('school.index', [
            'title' => 'Équipements',
            'createRoute' => 'equipment.create',
            'columns' => ['name' => 'Équipement', 'category' => 'Catégorie', 'quantity' => 'Quantité', 'location' => 'Emplacement', 'condition' => 'État'],
            'rows' => $rows,
        ]);
    }

    public function create(): View
    {
        return $this->form(new Equipment());
    }

    public function store(Request $request): RedirectResponse
    {
        Equipment::create($this->validated($request));

        return redirect()->route('equipment.index')->with('status', 'Équipement ajouté.');
    }

    public function edit(Equipment $equipment): View
    {
        return $this->form($equipment);
    }

    public function update(Request $request, Equipment $equipment): RedirectResponse
    {
        $equipment->update($this->validated($request));

        return redirect()->route('equipment.index')->with('status', 'Équipement modifié.');
    }

    public function destroy(Equipment $equipment): RedirectResponse
    {
        $equipment->delete();

        return redirect()->route('equipment.index')->with('status', 'Équipement supprimé.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:0', 'max:1000000'],
            'location' => ['nullable', 'string', 'max:255'],
            'condition' => ['required', 'in:good,maintenance,damaged'],
            'purchase_date' => ['nullable', 'date'],
            'supplier' => ['nullable', 'string', 'max:255'],
        ]);
    }

    private function form(Equipment $equipment): View
    {
        $editing = $equipment->exists;

        return view('school.form', [
            'title' => $editing ? 'Modifier un équipement' : 'Ajouter un équipement',
            'action' => $editing ? route('equipment.update', $equipment) : route('equipment.store'),
            'method' => $editing ? 'PUT' : 'POST',
            'record' => $equipment,
            'fields' => [
                'name' => ['label' => 'Nom', 'type' => 'text', 'required' => true],
                'category' => ['label' => 'Catégorie', 'type' => 'text', 'required' => true],
                'quantity' => ['label' => 'Quantité', 'type' => 'number', 'required' => true, 'attributes' => ['min' => '0', 'step' => '1']],
                'location' => ['label' => 'Emplacement', 'type' => 'text'],
                'condition' => [
                    'label' => 'État',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['good' => 'Bon état', 'maintenance' => 'En réparation', 'damaged' => 'Endommagé'],
                ],
                'purchase_date' => ['label' => 'Date d’achat', 'type' => 'date'],
                'supplier' => ['label' => 'Fournisseur', 'type' => 'text'],
            ],
        ]);
    }
}
