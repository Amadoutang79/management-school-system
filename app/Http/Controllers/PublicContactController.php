<?php

namespace App\Http\Controllers;

use App\Mail\PublicContactMessage;
use App\Models\SchoolSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class PublicContactController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $contact = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $recipient = SchoolSetting::query()->value('email');

        if (! $recipient) {
            throw ValidationException::withMessages([
                'contact' => 'Le courriel de l’établissement doit être configuré avant de recevoir des messages.',
            ]);
        }

        Mail::to($recipient)->send(new PublicContactMessage($contact));

        return redirect()->to(route('home').'#contact')
            ->with('contact_status', 'Votre message a été envoyé. Merci de nous avoir contactés.');
    }
}
