
@extends('layouts.app')

@section('title', 'Books')

@section('content')
<div class="card">
    <h1>Library Books</h1>
    <p>Manage the books available in your library.</p>
    <a href="{{ route('books.create') }}" class="btn">+ Add New Book</a>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Author</th>
                <th>ISBN</th>
                <th>Category</th>
                <th>Available Copies</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($books as $book)
                <tr>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->author }}</td>
                    <td>{{ $book->isbn }}</td>
                    <td>{{ $book->category }}</td>
                    <td>{{ $book->copies_available }}</td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('books.show', $book) }}">View</a>
                            <a href="{{ route('books.edit', $book) }}">Edit</a>
                            <form action="{{ route('books.destroy', $book) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="danger" onclick="return confirm('Delete this book?')">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No books added yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
