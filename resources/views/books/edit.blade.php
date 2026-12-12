
@extends('layouts.app')

@section('title', 'Edit Book')

@section('content')
<div class="card">
    <h1>Edit Book</h1>

    <form action="{{ route('books.update', $book) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Book Title</label>
        <input type="text" name="title"
               value="{{ old('title', $book->title) }}" required>

        <label>Author</label>
        <input type="text" name="author"
               value="{{ old('author', $book->author) }}" required>

        <label>ISBN</label>
        <input type="text" name="isbn"
               value="{{ old('isbn', $book->isbn) }}" required>

        <label>Category</label>
        <input type="text" name="category"
               value="{{ old('category', $book->category) }}" required>

        <label>Available Copies</label>
        <input type="number" name="copies_available"
               value="{{ old('copies_available', $book->copies_available) }}"
               min="0" required>

        <button type="submit">Update Book</button>
        <a href="{{ route('books.index') }}" class="btn danger">Cancel</a>
    </form>
</div>
@endsection
