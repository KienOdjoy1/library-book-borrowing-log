
@extends('layouts.app')

@section('title', 'Borrowing Log')

@section('content')
<div class="card">
    <h1>Borrow a Book</h1>

    <form action="{{ route('borrowings.store') }}" method="POST">
        @csrf

        <label>Select Book</label>
        <select name="book_id" required>
            <option value="">Choose a book</option>
            @foreach($books as $book)
                <option value="{{ $book->id }}" @selected(old('book_id') == $book->id)>
                    {{ $book->title }} ({{ $book->copies_available }} available)
                </option>
            @endforeach
        </select>

        <label>Borrower Name</label>
        <input type="text" name="borrower_name"
               value="{{ old('borrower_name') }}" required>

        <label>Borrower ID Number</label>
        <input type="text" name="borrower_id_number"
               value="{{ old('borrower_id_number') }}" required>

        <label>Borrowed Date</label>
        <input type="date" name="borrowed_at"
               value="{{ old('borrowed_at', now()->toDateString()) }}" required>

        <label>Due Date</label>
        <input type="date" name="due_date"
               value="{{ old('due_date') }}" required>

        <button type="submit">Borrow Book</button>
    </form>
</div>

<div class="card">
    <h1>Borrowing Records</h1>

    <table>
        <thead>
            <tr>
                <th>Book</th>
                <th>Borrower</th>
                <th>ID Number</th>
                <th>Borrowed Date</th>
                <th>Due Date</th>
                <th>Returned Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse($borrowings as $borrowing)
                <tr>
                    <td>{{ $borrowing->book->title }}</td>
                    <td>{{ $borrowing->borrower_name }}</td>
                    <td>{{ $borrowing->borrower_id_number }}</td>
                    <td>{{ $borrowing->borrowed_at->format('M d, Y') }}</td>
                    <td>{{ $borrowing->due_date->format('M d, Y') }}</td>
                    <td>
                        {{ $borrowing->returned_at?->format('M d, Y') ?? 'Not returned' }}
                    </td>
                    <td>
                        @if($borrowing->returned_at)
                            Returned
                        @elseif($borrowing->due_date->isPast())
                            Overdue
                        @else
                            Borrowed
                        @endif
                    </td>
                    <td>
                        @if(!$borrowing->returned_at)
                            <form action="{{ route('borrowings.return', $borrowing) }}"
                                  method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit">Return Book</button>
                            </form>
                        @else
                            Completed
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">No borrowing records yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
