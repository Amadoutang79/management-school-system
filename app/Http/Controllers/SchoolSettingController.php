<?php

namespace App\Http\Controllers;

use App\Models\SchoolSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SchoolSettingController extends Controller
{
    public function edit(): View
    {
        return view('settings.edit', [
            'settings' => SchoolSetting::firstOrFail(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $settings = SchoolSetting::firstOrFail();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:2000'],
            'currency' => ['required', 'string', 'size:3', 'alpha'],
            'grading_max' => ['required', 'integer', 'between:1,100'],
        ]);
        $validated['currency'] = strtoupper($validated['currency']);
        $settings->update($validated);

        return redirect()->route('settings.edit')->with('status', 'Paramètres de l’établissement enregistrés.');
    }
}
