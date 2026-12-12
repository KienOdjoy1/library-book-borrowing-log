
@extends('layouts.app')

@section('title', 'Book Details')

@section('content')
<div class="card">
    <h1>Book Details</h1>

    <p><strong>Title:</strong> {{ $book->title }}</p>
    <p><strong>Author:</strong> {{ $book->author }}</p>
    <p><strong>ISBN:</strong> {{ $book->isbn }}</p>
    <p><strong>Category:</strong> {{ $book->category }}</p>
    <p><strong>Available Copies:</strong> {{ $book->copies_available }}</p>

    <a href="{{ route('books.edit', $book) }}" class="btn">Edit Book</a>
    <a href="{{ route('books.index') }}" class="btn danger">Back</a>
</div>

<div class="card">
    <h2>Borrowing History</h2>

    @if ($book->borrowings->count() > 0)
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Borrower</th>
                        <th>ID Number</th>
                        <th>Borrowed Date</th>
                        <th>Due Date</th>
                        <th>Returned Date</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($book->borrowings as $borrowing)
                        <tr>
                            <td>{{ $borrowing->borrower_name }}</td>
                            <td>{{ $borrowing->borrower_id_number }}</td>
                            <td>{{ $borrowing->borrowed_at->format('M d, Y') }}</td>
                            <td>{{ $borrowing->due_date->format('M d, Y') }}</td>
                            <td>
                                {{ $borrowing->returned_at
                                    ? $borrowing->returned_at->format('M d, Y')
                                    : 'Not yet returned' }}
                            </td>
                            <td>
                                @if ($borrowing->returned_at)
                                    Returned
                                @elseif ($borrowing->due_date->toDateString() < now()->toDateString())
                                    Overdue
                                @else
                                    Borrowed
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p>No borrowing history for this book yet.</p>
    @endif
</div>
@endsection
