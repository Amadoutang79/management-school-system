<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Guardian;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\StaffMember;
use App\Mail\SchoolAnnouncementMail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        $rows = Announcement::latest()->paginate(15)->through(fn (Announcement $announcement) => [
            'title' => $announcement->title,
            'audience' => Announcement::AUDIENCES[$announcement->audience],
            'publish_at' => $announcement->publish_at?->format('d/m/Y H:i') ?: '—',
            'status' => $announcement->status === 'published' ? 'Publiée' : 'Brouillon',
            'edit_url' => route('announcements.edit', $announcement),
            'delete_url' => route('announcements.destroy', $announcement),
        ]);

        return view('school.index', [
            'title' => 'Communications et annonces',
            'createRoute' => 'announcements.create',
            'columns' => ['title' => 'Annonce', 'audience' => 'Destinataires', 'publish_at' => 'Publication prévue', 'status' => 'Statut'],
            'rows' => $rows,
        ]);
    }

    public function create(): View
    {
        return $this->form(new Announcement());
    }

    public function store(Request $request): RedirectResponse
    {
        Announcement::create([
            ...$this->validated($request),
            'created_by' => $request->user()->id,
        ]);

        return redirect()->route('announcements.index')->with('status', 'Annonce enregistrée.');
    }

    public function edit(Announcement $announcement): View
    {
        return $this->form($announcement);
    }

    public function update(Request $request, Announcement $announcement): RedirectResponse
    {
        $announcement->update($this->validated($request));

        return redirect()->route('announcements.index')->with('status', 'Annonce modifiée.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $announcement->delete();

        return redirect()->route('announcements.index')->with('status', 'Annonce supprimée.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:10000'],
            'audience' => ['required', 'in:'.implode(',', array_keys(Announcement::AUDIENCES))],
            'publish_at' => ['nullable', 'date'],
            'status' => ['required', 'in:draft,published'],
        ]);
    }

    private function form(Announcement $announcement): View
    {
        $editing = $announcement->exists;

        return view('announcements.form', [
            'announcement' => $announcement,
            'action' => $editing ? route('announcements.update', $announcement) : route('announcements.store'),
            'method' => $editing ? 'PUT' : 'POST',
            'title' => $editing ? 'Modifier une annonce' : 'Créer une annonce',
            'deliveryCount' => $announcement->deliveries()->count(),
        ]);
    }

    public function send(Announcement $announcement): RedirectResponse
    {
        if ($announcement->status !== 'published') {
            throw ValidationException::withMessages([
                'announcement' => 'Publiez l’annonce avant de l’envoyer.',
            ]);
        }

        if ($announcement->publish_at?->isFuture()) {
            throw ValidationException::withMessages([
                'announcement' => 'Cette annonce est programmée pour une date ultérieure.',
            ]);
        }

        $recipients = $this->recipients($announcement);
        if ($recipients->isEmpty()) {
            throw ValidationException::withMessages([
                'announcement' => 'Aucune adresse courriel valide ne correspond à ce public.',
            ]);
        }

        $sentEmails = $announcement->deliveries()->pluck('email')->map(
            fn (string $email) => mb_strtolower($email)
        );
        $pending = $recipients->diff($sentEmails);

        foreach ($pending as $email) {
            Mail::to($email)->send(new SchoolAnnouncementMail($announcement));
            $announcement->deliveries()->create([
                'email' => $email,
                'sent_at' => now(),
            ]);
        }

        $sentCount = $pending->count();
        $message = $sentCount > 0
            ? "{$sentCount} courriel(s) envoyé(s)."
            : 'Tous les destinataires ont déjà reçu cette annonce.';

        return redirect()->route('announcements.edit', $announcement)->with('status', $message);
    }

    private function recipients(Announcement $announcement): Collection
    {
        $sources = match ($announcement->audience) {
            'parents' => [Guardian::query()],
            'teachers' => [Teacher::query()],
            'students' => [Student::query()->where('status', 'active')],
            'staff' => [StaffMember::query()->where('status', 'active')],
            default => [
                Guardian::query(),
                Teacher::query(),
                Student::query()->where('status', 'active'),
                StaffMember::query()->where('status', 'active'),
            ],
        };

        return collect($sources)
            ->flatMap(fn ($query) => $query->whereNotNull('email')->pluck('email'))
            ->filter(fn ($email) => filter_var($email, FILTER_VALIDATE_EMAIL) !== false)
            ->map(fn ($email) => mb_strtolower(trim($email)))
            ->unique()
            ->values();
    }
}
