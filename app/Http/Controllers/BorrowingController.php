<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BorrowingController extends Controller
{
    public function index()
    {
        $borrowings = Borrowing::with('book')
            ->latest()
            ->get();

        $books = Book::where('copies_available', '>', 0)
            ->orderBy('title')
            ->get();

        return view('borrowings.index', compact('borrowings', 'books'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'borrower_name' => 'required|string|max:255',
            'borrower_id_number' => 'required|string|max:255',
            'borrowed_at' => 'required|date_format:Y-m-d',
            'due_date' => 'required|date_format:Y-m-d',
        ]);

        // Validate due date against borrowed date
        if ($validated['due_date'] < $validated['borrowed_at']) {
            throw ValidationException::withMessages([
                'due_date' => 'The due date must be after or equal to borrowed date.',
            ]);
        }

        DB::transaction(function () use ($validated) {
            $book = Book::whereKey($validated['book_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($book->copies_available < 1) {
                throw ValidationException::withMessages([
                    'book_id' => 'No available copies of this book.',
                ]);
            }

            $book->decrement('copies_available');

            Borrowing::create($validated);
        });

        return redirect()
            ->route('borrowings.index')
            ->with('success', 'Book borrowed successfully!');
    }

    public function returnBook(Borrowing $borrowing)
    {
        DB::transaction(function () use ($borrowing) {
            $borrowing = Borrowing::whereKey($borrowing->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($borrowing->returned_at !== null) {
                throw ValidationException::withMessages([
                    'borrowing' => 'This book has already been returned.',
                ]);
            }

            $borrowing->update([
                'returned_at' => now()->toDateString(),
            ]);

            $borrowing->book()->increment('copies_available');
        });

        return redirect()
            ->route('borrowings.index')
            ->with('success', 'Book returned successfully!');
    }
}
