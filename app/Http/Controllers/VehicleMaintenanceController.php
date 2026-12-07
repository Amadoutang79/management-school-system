<?php

namespace App\Http\Controllers;

use App\Models\TransportRoute;
use App\Models\VehicleMaintenanceRecord;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class VehicleMaintenanceController extends Controller
{
    public function index(): View
    {
        return view('transport.maintenance-index', [
            'records' => VehicleMaintenanceRecord::with('route')
                ->orderByRaw("CASE status WHEN 'scheduled' THEN 0 ELSE 1 END")
                ->orderBy('scheduled_on')
                ->paginate(25),
        ]);
    }

    public function create(): View
    {
        return view('transport.maintenance-form', [
            'routes' => TransportRoute::orderBy('name')->pluck('name', 'id'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        VehicleMaintenanceRecord::create([
            ...$request->validate([
                'transport_route_id' => ['required', 'exists:transport_routes,id'],
                'title' => ['required', 'string', 'max:255'],
                'description' => ['nullable', 'string', 'max:2000'],
                'scheduled_on' => ['required', 'date'],
                'vendor' => ['nullable', 'string', 'max:255'],
                'cost' => ['required', 'numeric', 'min:0', 'max:99999999'],
            ]),
            'status' => 'scheduled',
            'recorded_by' => $request->user()->id,
        ]);

        return redirect()->route('transport.maintenance.index')->with('status', 'Intervention de maintenance planifiée.');
    }

    public function complete(Request $request, VehicleMaintenanceRecord $maintenance): RedirectResponse
    {
        if ($maintenance->status !== 'scheduled') {
            throw ValidationException::withMessages([
                'maintenance' => 'Cette intervention est déjà terminée.',
            ]);
        }

        $data = $request->validate([
            'completed_on' => ['required', 'date'],
            'cost' => ['required', 'numeric', 'min:0', 'max:99999999'],
        ]);

        $updated = VehicleMaintenanceRecord::whereKey($maintenance->id)
            ->where('status', 'scheduled')
            ->update([
                ...$data,
                'status' => 'completed',
                'updated_at' => now(),
            ]);

        if ($updated !== 1) {
            throw ValidationException::withMessages([
                'maintenance' => 'Cette intervention vient d’être mise à jour.',
            ]);
        }

        return redirect()->route('transport.maintenance.index')->with('status', 'Maintenance marquée comme terminée.');
    }
}
