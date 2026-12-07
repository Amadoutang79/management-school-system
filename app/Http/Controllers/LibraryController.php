<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookLoan;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LibraryController extends Controller
{
    public function index(): View
    {
        return view('library.index', [
            'books' => Book::withCount(['loans as active_loans' => fn ($query) => $query->whereNull('returned_at')])
                ->orderBy('title')
                ->paginate(20),
            'loans' => BookLoan::with(['book', 'student'])
                ->whereNull('returned_at')
                ->orderBy('due_at')
                ->paginate(20, ['*'], 'loans_page'),
        ]);
    }

    public function create(): View
    {
        return view('library.book-form');
    }

    public function store(Request $request): RedirectResponse
    {
        Book::create($request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['nullable', 'string', 'max:255'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:255'],
            'isbn' => ['nullable', 'string', 'max:50', 'unique:books,isbn'],
            'copies_total' => ['required', 'integer', 'min:1', 'max:10000'],
        ]));

        return redirect()->route('library.index')->with('status', 'Livre ajouté à la bibliothèque.');
    }

    public function loan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'book_id' => ['required', 'exists:books,id'],
            'student_id' => ['required', 'exists:students,id'],
            'loaned_at' => ['required', 'date'],
            'due_at' => ['required', 'date', 'after_or_equal:loaned_at'],
        ]);

        DB::transaction(function () use ($data): void {
            $book = Book::whereKey($data['book_id'])->lockForUpdate()->firstOrFail();
            $student = Student::whereKey($data['student_id'])->firstOrFail();

            if ($student->status !== 'active') {
                throw ValidationException::withMessages(['student_id' => 'Seuls les élèves actifs peuvent emprunter un livre.']);
            }

            if ($book->loans()->whereNull('returned_at')->count() >= $book->copies_total) {
                throw ValidationException::withMessages(['book_id' => 'Aucun exemplaire de ce livre n’est disponible.']);
            }

            if ($book->loans()->where('student_id', $student->id)->whereNull('returned_at')->exists()) {
                throw ValidationException::withMessages(['book_id' => 'Cet élève a déjà emprunté un exemplaire de ce livre.']);
            }

            $book->loans()->create([
                ...$data,
                'returned_at' => null,
            ]);
        });

        return redirect()->route('library.index')->with('status', 'Prêt enregistré.');
    }

    public function return(BookLoan $loan): RedirectResponse
    {
        if ($loan->returned_at !== null) {
            throw ValidationException::withMessages(['loan' => 'Ce livre a déjà été retourné.']);
        }

        $loan->update(['returned_at' => today()->toDateString()]);

        return redirect()->route('library.index')->with('status', 'Retour du livre enregistré.');
    }

    public function loanForm(): View
    {
        return view('library.loan-form', [
            'books' => Book::orderBy('title')->get(),
            'students' => Student::where('status', 'active')->orderBy('name')->get(),
        ]);
    }
}
