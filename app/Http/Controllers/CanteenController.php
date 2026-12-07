<?php

namespace App\Http\Controllers;

use App\Models\CanteenMenu;
use App\Models\CanteenOrder;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CanteenController extends Controller
{
    public function index(): View
    {
        return view('canteen.index', [
            'menus' => CanteenMenu::withCount('orders')
                ->withSum('orders as ordered_servings', 'quantity')
                ->orderByDesc('menu_date')
                ->paginate(15),
            'orders' => CanteenOrder::with(['menu', 'student'])
                ->latest()
                ->paginate(20, ['*'], 'orders_page'),
        ]);
    }

    public function createMenu(): View
    {
        return view('canteen.menu-form');
    }

    public function storeMenu(Request $request): RedirectResponse
    {
        CanteenMenu::create($request->validate([
            'name' => ['required', 'string', 'max:255'],
            'menu_date' => ['required', 'date'],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999'],
            'servings_total' => ['required', 'integer', 'min:1', 'max:100000'],
        ]));

        return redirect()->route('canteen.index')->with('status', 'Menu de cantine ajouté.');
    }

    public function createOrder(): View
    {
        return view('canteen.order-form', [
            'menus' => CanteenMenu::whereDate('menu_date', '>=', today())->orderBy('menu_date')->get(),
            'students' => Student::where('status', 'active')->orderBy('name')->get(),
        ]);
    }

    public function storeOrder(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'canteen_menu_id' => ['required', 'exists:canteen_menus,id'],
            'student_id' => ['required', 'exists:students,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:1000'],
            'amount_paid' => ['nullable', 'numeric', 'min:0', 'max:99999999'],
        ]);

        DB::transaction(function () use ($data): void {
            $menu = CanteenMenu::whereKey($data['canteen_menu_id'])->lockForUpdate()->firstOrFail();
            $student = Student::whereKey($data['student_id'])->firstOrFail();

            if ($student->status !== 'active') {
                throw ValidationException::withMessages(['student_id' => 'Seuls les élèves actifs peuvent commander un repas.']);
            }

            if ($menu->menu_date->lt(today())) {
                throw ValidationException::withMessages(['canteen_menu_id' => 'La date de ce menu est passée.']);
            }

            if ($menu->orders()->where('student_id', $student->id)->exists()) {
                throw ValidationException::withMessages(['student_id' => 'Une commande existe déjà pour cet élève et ce menu.']);
            }

            $ordered = (int) $menu->orders()->sum('quantity');
            if ($ordered + $data['quantity'] > $menu->servings_total) {
                throw ValidationException::withMessages(['quantity' => 'Le nombre de portions disponibles est insuffisant.']);
            }

            $amountPaid = (float) ($data['amount_paid'] ?? 0);
            $total = (float) $menu->price * (int) $data['quantity'];
            if ($amountPaid > $total) {
                throw ValidationException::withMessages(['amount_paid' => 'Le montant payé dépasse le total de la commande.']);
            }

            CanteenOrder::create([
                'canteen_menu_id' => $menu->id,
                'student_id' => $student->id,
                'quantity' => $data['quantity'],
                'amount_paid' => $amountPaid,
                'status' => $amountPaid >= $total ? 'paid' : 'pending',
            ]);
        });

        return redirect()->route('canteen.index')->with('status', 'Commande de cantine enregistrée.');
    }
}
